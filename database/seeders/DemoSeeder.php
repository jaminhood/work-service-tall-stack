<?php

namespace Database\Seeders;

use App\Enums\ShipmentStatus;
use App\Models\Address;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\DriverAssignment;
use App\Models\DriverLocation;
use App\Models\Payment;
use App\Models\ProofOfDelivery;
use App\Models\RateCard;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\ShipmentStatusHistory;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Fills the database with realistic demo data for a logistics platform.
 * Run on a fresh database:  php artisan migrate:fresh --seed
 *
 * Every demo account uses the password "password".
 */
class DemoSeeder extends Seeder
{
    // Demo city. Change these to match the market you are pitching to.
    private const CITY = 'Port Harcourt';
    private const STATE = 'Rivers';
    private const COUNTRY = 'NG';
    private const BASE_LAT = 4.8156;
    private const BASE_LNG = 7.0498;

    private string $password;

    private User $dispatcher;

    public function run(): void
    {
        $this->password = Hash::make('password');

        DB::transaction(function () {
            $this->makeUser('Demo Admin', 'admin@demo.test', 'admin');
            $this->dispatcher = $this->makeUser('Demo Dispatcher', 'dispatcher@demo.test', 'dispatcher');

            $rates = $this->seedRateCards();
            $drivers = $this->seedDrivers();
            $customers = $this->seedCustomers();

            $this->seedShipments($customers, $drivers, $rates);
        });

        $this->command?->info('Demo data ready. Logins (password: "password"):');
        $this->command?->line('  admin@demo.test, dispatcher@demo.test, driver1@demo.test, customer1@demo.test');
    }

    private function seedRateCards(): Collection
    {
        // Amounts are in minor units (for example, kobo or cents).
        $cards = [
            ['Standard delivery', 'standard', 150000, 12000, 5000, 200000],
            ['Express delivery', 'express', 250000, 18000, 6000, 350000],
            ['Same-day delivery', 'same_day', 400000, 25000, 8000, 600000],
        ];

        return collect($cards)->map(fn (array $c) => RateCard::create([
            'name' => $c[0],
            'service_type' => $c[1],
            'base_fee' => $c[2],
            'per_km_fee' => $c[3],
            'per_kg_fee' => $c[4],
            'minimum_fee' => $c[5],
            'currency' => 'NGN',
            'is_active' => true,
        ]));
    }

    private function seedDrivers(): Collection
    {
        $fleet = [
            ['bike', 'available'],
            ['bike', 'available'],
            ['bike', 'offline'],
            ['van', 'available'],
            ['van', 'available'],
            ['truck', 'available'],
        ];

        $models = [
            'bike' => ['Honda', 'CG 125', 30],
            'van' => ['Toyota', 'Hiace', 800],
            'truck' => ['Isuzu', 'NPR', 3000],
        ];

        $drivers = collect();

        foreach ($fleet as $index => [$type, $status]) {
            $user = $this->makeUser(fake()->name(), 'driver'.($index + 1).'@demo.test', 'driver');

            $vehicle = Vehicle::create([
                'type' => $type,
                'plate_number' => $this->plate(),
                'make' => $models[$type][0],
                'model' => $models[$type][1],
                'capacity_kg' => $models[$type][2],
                'status' => 'available',
            ]);

            $drivers->push(Driver::create([
                'user_id' => $user->id,
                'vehicle_id' => $vehicle->id,
                'license_number' => strtoupper(Str::random(10)),
                'status' => $status,
                'is_verified' => true,
                'current_lat' => self::BASE_LAT + $this->jitter(),
                'current_lng' => self::BASE_LNG + $this->jitter(),
                'last_seen_at' => $status === 'offline' ? now()->subHours(6) : now(),
            ]));
        }

        return $drivers;
    }

    private function seedCustomers(): Collection
    {
        $profiles = [
            ['business', 'Greenleaf Pharmacy', ['Store', 'Warehouse']],
            ['business', 'Nova Fashion Store', ['Store', 'Warehouse']],
            ['individual', null, ['Home', 'Office']],
            ['individual', null, ['Home', 'Office']],
            ['business', 'Bright Foods Ltd', ['Kitchen', 'Warehouse']],
        ];

        $customers = collect();

        foreach ($profiles as $index => [$type, $company, $labels]) {
            $number = $index + 1;
            $user = $this->makeUser(fake()->name(), "customer{$number}@demo.test", 'customer');

            $customer = Customer::create([
                'user_id' => $user->id,
                'type' => $type,
                'company_name' => $company,
                'billing_email' => $user->email,
            ]);

            $wallet = Wallet::create(['user_id' => $user->id, 'balance' => 0, 'currency' => 'NGN']);
            $wallet->credit(random_int(20000, 150000) * 100, "seed-topup-{$number}", 'Wallet top-up');

            $addresses = collect($labels)->map(fn (string $label) => $this->makeAddress($customer->id, $label));
            $customer->setRelation('addresses', $addresses);

            $customers->push($customer);
        }

        return $customers;
    }

    private function seedShipments(Collection $customers, Collection $drivers, Collection $rates): void
    {
        $plan = [
            'pending' => 4,
            'assigned' => 4,
            'picked_up' => 3,
            'in_transit' => 5,
            'out_for_delivery' => 4,
            'delivered' => 18,
            'failed' => 2,
            'cancelled' => 3,
        ];

        foreach ($plan as $status => $count) {
            for ($i = 0; $i < $count; $i++) {
                $this->makeShipment(ShipmentStatus::from($status), $customers, $drivers, $rates);
            }
        }
    }

    private function makeShipment(ShipmentStatus $status, Collection $customers, Collection $drivers, Collection $rates): void
    {
        $customer = $customers->random();
        $pickup = $customer->addresses->random();
        $delivery = $this->makeAddress(null);
        $rate = $rates->random();

        $distance = round(mt_rand(20, 250) / 10, 2);
        $weight = round(mt_rand(5, 300) / 10, 2);
        $fee = $rate->quote($distance, $weight);

        // Work out the status timeline first, so the shipment can carry the right timestamps.
        $flow = $this->flowFor($status);
        $stepGap = 20;
        $start = $status->isFinal()
            ? now()->subDays(random_int(1, 14))->subMinutes(random_int(0, 600))
            : now()->subMinutes((count($flow) - 1) * $stepGap + random_int(5, 60));

        $times = [];
        $clock = $start->copy();
        foreach ($flow as $index => $step) {
            if ($index > 0) {
                $clock = $clock->copy()->addMinutes(random_int(8, $stepGap));
            }
            $times[] = [$step, $clock->copy()];
        }
        $lastTime = $clock->copy();

        $needsDriver = ! in_array($status, [ShipmentStatus::Pending, ShipmentStatus::Cancelled], true);
        $driver = $needsDriver ? $drivers->random() : null;

        $paid = match (true) {
            $status === ShipmentStatus::Delivered => true,
            $status === ShipmentStatus::Pending, $status === ShipmentStatus::Cancelled => false,
            default => fake()->boolean(60),
        };

        $itemNames = fake()->randomElements(
            ['Documents', 'Phone accessories', 'Clothing parcel', 'Medical supplies', 'Grocery box', 'Shoes', 'Small electronics', 'Cosmetics'],
            random_int(1, 3),
        );

        $shipment = Shipment::create([
            'tracking_number' => 'DLV-'.strtoupper(Str::random(8)),
            'customer_id' => $customer->id,
            'driver_id' => $driver?->id,
            'pickup_address_id' => $pickup->id,
            'delivery_address_id' => $delivery->id,
            'created_by' => $this->dispatcher->id,
            'service_type' => $rate->service_type,
            'status' => $status->value,
            'description' => $itemNames[0],
            'total_weight_kg' => $weight,
            'distance_km' => $distance,
            'delivery_fee' => $fee,
            'cod_amount' => fake()->boolean(25) ? random_int(5000, 60000) * 100 : 0,
            'total_amount' => $fee,
            'currency' => $rate->currency,
            'payment_status' => $paid ? 'paid' : 'unpaid',
            'delivery_otp' => (string) random_int(1000, 9999),
            'scheduled_pickup_at' => $start,
            'picked_up_at' => $this->timeOf($times, ShipmentStatus::PickedUp),
            'delivered_at' => $this->timeOf($times, ShipmentStatus::Delivered),
            'cancelled_at' => $this->timeOf($times, ShipmentStatus::Cancelled),
            'cancellation_reason' => $status === ShipmentStatus::Cancelled ? 'Cancelled by customer' : null,
            'created_at' => $start,
            'updated_at' => $lastTime,
        ]);

        foreach ($itemNames as $name) {
            ShipmentItem::create([
                'shipment_id' => $shipment->id,
                'name' => $name,
                'quantity' => random_int(1, 3),
                'weight_kg' => round($weight / count($itemNames), 2),
                'declared_value' => random_int(3000, 40000) * 100,
            ]);
        }

        // Tracking timeline
        foreach ($times as [$step, $time]) {
            $driverStep = in_array($step, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::OutForDelivery, ShipmentStatus::Failed], true);
            [$lat, $lng] = $driverStep ? $this->between($pickup, $delivery, $this->progressFor($step)) : [null, null];

            ShipmentStatusHistory::create([
                'shipment_id' => $shipment->id,
                'status' => $step->value,
                'note' => $this->noteFor($step),
                'changed_by' => $driverStep && $driver ? $driver->user_id : $this->dispatcher->id,
                'lat' => $lat,
                'lng' => $lng,
                'created_at' => $time,
                'updated_at' => $time,
            ]);
        }

        if ($driver) {
            $this->makeAssignments($shipment, $driver, $drivers, $this->timeOf($times, ShipmentStatus::Assigned));
        }

        if ($status === ShipmentStatus::Delivered) {
            $deliveredAt = $this->timeOf($times, ShipmentStatus::Delivered);

            ProofOfDelivery::create([
                'shipment_id' => $shipment->id,
                'driver_id' => $driver->id,
                'recipient_name' => $delivery->contact_name,
                'photo_path' => 'demo/pod/'.Str::uuid().'.jpg',
                'signature_path' => fake()->boolean(60) ? 'demo/signatures/'.Str::uuid().'.png' : null,
                'otp_verified' => fake()->boolean(70),
                'lat' => $delivery->lat,
                'lng' => $delivery->lng,
                'delivered_at' => $deliveredAt,
                'created_at' => $deliveredAt,
                'updated_at' => $deliveredAt,
            ]);
        }

        if ($paid) {
            $provider = fake()->randomElement(['paystack', 'flutterwave', 'cash']);
            $paidAt = $start->copy()->addMinutes(2);

            Payment::create([
                'shipment_id' => $shipment->id,
                'user_id' => $customer->user_id,
                'provider' => $provider,
                'reference' => strtoupper($provider).'-'.strtoupper(Str::random(12)),
                'amount' => $fee,
                'currency' => $rate->currency,
                'status' => 'successful',
                'paid_at' => $paidAt,
                'meta' => ['demo' => true],
                'created_at' => $paidAt,
                'updated_at' => $paidAt,
            ]);
        }

        if ($driver && in_array($status, [ShipmentStatus::PickedUp, ShipmentStatus::InTransit, ShipmentStatus::OutForDelivery], true)) {
            $this->makeTrail($shipment, $driver, $pickup, $delivery, $status);
        }
    }

    /** Offer history: sometimes another driver rejected the job first. */
    private function makeAssignments(Shipment $shipment, Driver $driver, Collection $drivers, Carbon $assignedAt): void
    {
        if ($drivers->count() > 1 && fake()->boolean(30)) {
            $other = $drivers->where('id', '!=', $driver->id)->random();
            $offeredAt = $assignedAt->copy()->subMinutes(5);

            DriverAssignment::create([
                'shipment_id' => $shipment->id,
                'driver_id' => $other->id,
                'assigned_by' => $this->dispatcher->id,
                'status' => 'rejected',
                'responded_at' => $assignedAt->copy()->subMinutes(3),
                'created_at' => $offeredAt,
                'updated_at' => $offeredAt,
            ]);
        }

        DriverAssignment::create([
            'shipment_id' => $shipment->id,
            'driver_id' => $driver->id,
            'assigned_by' => $this->dispatcher->id,
            'status' => 'accepted',
            'responded_at' => $assignedAt->copy()->addMinute(),
            'created_at' => $assignedAt,
            'updated_at' => $assignedAt,
        ]);
    }

    /** A short GPS trail so the live map has something to draw. */
    private function makeTrail(Shipment $shipment, Driver $driver, Address $pickup, Address $delivery, ShipmentStatus $status): void
    {
        [$from, $to] = match ($status) {
            ShipmentStatus::PickedUp => [0.0, 0.05],
            ShipmentStatus::InTransit => [0.2, 0.6],
            default => [0.7, 0.95],
        };

        $points = 8;
        $lat = $lng = null;

        for ($k = 0; $k < $points; $k++) {
            $fraction = $from + ($to - $from) * ($k / ($points - 1));
            [$lat, $lng] = $this->between($pickup, $delivery, $fraction);

            DriverLocation::create([
                'driver_id' => $driver->id,
                'shipment_id' => $shipment->id,
                'lat' => $lat,
                'lng' => $lng,
                'speed_kmh' => mt_rand(150, 450) / 10,
                'heading' => random_int(0, 359),
                'recorded_at' => now()->subMinutes($points - $k),
            ]);
        }

        $driver->update([
            'status' => 'busy',
            'current_lat' => $lat,
            'current_lng' => $lng,
            'last_seen_at' => now(),
        ]);

        $driver->vehicle?->update(['status' => 'in_use']);
    }

    private function flowFor(ShipmentStatus $status): array
    {
        $P = ShipmentStatus::Pending;
        $A = ShipmentStatus::Assigned;
        $U = ShipmentStatus::PickedUp;
        $T = ShipmentStatus::InTransit;
        $O = ShipmentStatus::OutForDelivery;

        return match ($status) {
            ShipmentStatus::Pending => [$P],
            ShipmentStatus::Assigned => [$P, $A],
            ShipmentStatus::PickedUp => [$P, $A, $U],
            ShipmentStatus::InTransit => [$P, $A, $U, $T],
            ShipmentStatus::OutForDelivery => [$P, $A, $U, $T, $O],
            ShipmentStatus::Delivered => [$P, $A, $U, $T, $O, ShipmentStatus::Delivered],
            ShipmentStatus::Failed => [$P, $A, $U, $T, ShipmentStatus::Failed],
            ShipmentStatus::Cancelled => [$P, ShipmentStatus::Cancelled],
        };
    }

    private function noteFor(ShipmentStatus $status): string
    {
        return match ($status) {
            ShipmentStatus::Pending => 'Order received',
            ShipmentStatus::Assigned => 'Driver assigned by dispatch',
            ShipmentStatus::PickedUp => 'Package collected from sender',
            ShipmentStatus::InTransit => 'On the way to the destination',
            ShipmentStatus::OutForDelivery => 'Driver is nearby',
            ShipmentStatus::Delivered => 'Delivered to recipient',
            ShipmentStatus::Failed => 'Recipient unavailable at delivery address',
            ShipmentStatus::Cancelled => 'Cancelled by customer',
        };
    }

    /** How far along the route (0 to 1) a status usually happens. */
    private function progressFor(ShipmentStatus $status): float
    {
        return match ($status) {
            ShipmentStatus::PickedUp => 0.0,
            ShipmentStatus::InTransit => 0.5,
            ShipmentStatus::OutForDelivery => 0.85,
            default => 0.9,
        };
    }

    private function timeOf(array $times, ShipmentStatus $status): ?Carbon
    {
        foreach ($times as [$step, $time]) {
            if ($step === $status) {
                return $time;
            }
        }

        return null;
    }

    private function between(Address $from, Address $to, float $fraction): array
    {
        return [
            round($from->lat + ($to->lat - $from->lat) * $fraction, 7),
            round($from->lng + ($to->lng - $from->lng) * $fraction, 7),
        ];
    }

    private function makeAddress(?int $customerId, ?string $label = null): Address
    {
        return Address::create([
            'customer_id' => $customerId,
            'label' => $label,
            'contact_name' => fake()->name(),
            'contact_phone' => fake()->numerify('080########'),
            'line1' => fake()->buildingNumber().' '.fake()->streetName(),
            'city' => self::CITY,
            'state' => self::STATE,
            'country' => self::COUNTRY,
            'lat' => round(self::BASE_LAT + $this->jitter(), 7),
            'lng' => round(self::BASE_LNG + $this->jitter(), 7),
        ]);
    }

    private function makeUser(string $name, string $email, string $role): User
    {
        $user = new User();
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $this->password,
            'phone' => fake()->unique()->numerify('080########'),
            'is_active' => true,
            'email_verified_at' => now(),
        ])->save();

        // Roles are only assigned if spatie/laravel-permission is installed and the User model uses HasRoles.
        $roleClass = 'Spatie\\Permission\\Models\\Role';
        if (class_exists($roleClass) && method_exists($user, 'assignRole')) {
            $roleClass::findOrCreate($role, 'web');
            $user->assignRole($role);
        }

        return $user;
    }

    private function plate(): string
    {
        return strtoupper(Str::random(3)).'-'.random_int(100, 999).strtoupper(Str::random(2));
    }

    /** Random offset of up to about 4 km around the city centre. */
    private function jitter(): float
    {
        return mt_rand(-400, 400) / 10000;
    }
}
