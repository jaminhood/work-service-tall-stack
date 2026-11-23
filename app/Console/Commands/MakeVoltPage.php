<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\Models\Page;

#[Signature('make:volt-page {name} {--auth} {--guest}')]
#[Description('Create a Volt component and register its route')]
class MakeVoltPage extends Command
{
    public function handle()
    {
        $name = $this->argument('name');
        $group = $this->option('guest') ? 'guest' : 'auth';
        $directory = $group === 'guest' ? 'frontend' : 'admin';

        $segments = collect(explode('.', trim($name)))
            ->map(fn($segment) => Str::slug(trim($segment)))
            ->filter()
            ->values();

        if ($segments->isEmpty()) {
            $this->error('Invalid page name.');
            return self::FAILURE;
        }

        $slug = str()->slug($name);
        $slug = Page::generateUniqueSlug($group == 'guest' ? $slug : "n-{$slug}");
        $component = "pages.{$directory}.{$slug}";

        $voltPath = resource_path(
            'views/livewire/' . str_replace('.', '/', $component) . '.blade.php'
        );

        if (file_exists($voltPath)) {
            $this->error("Component already exists: {$name}");
            return self::FAILURE;
        }

        $this->call('make:volt', [
            'name' => $component,
            '--no-interaction' => true,
        ]);

        $targetFile = $group === 'guest'
            ? base_path('routes/guest.php')
            : base_path('routes/auth.php');

        $line = "  Volt::route('{$slug}', '{$component}')->name('{$slug}');\n";

        $contents = file_get_contents($targetFile);
        $marker = '  // AUTO-GENERATED-ROUTES';

        if (! str_contains($contents, $marker)) {
            $this->error("Marker not found in {$targetFile}");
            return self::FAILURE;
        }

        file_put_contents($targetFile, str_replace($marker, $line . $marker, $contents));

        if ($directory === 'admin') {
            $voltContent = <<<BLADE
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::app', ['title' => '{$name}'])] class extends Component {
    //
}; ?>

<div>
    <div class="relative mb-6 w-full space-y-6">
        <flux:heading class="capitalize" size="xl" level="1">{{ __('{$name}') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div
        class="relative aspect-video flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        //
    </div>
</div>
BLADE;
        } else {
            $voltContent = <<<BLADE
<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts::frontend', ['title' => '{$name}'])] class extends Component {
    //
}; ?>

<div>
    //
</div>

BLADE;
        }
        file_put_contents($voltPath, $voltContent);

        Page::create([
            'name'  => $name,
            'slug' => $slug,
            'group' => $group,
        ]);

        $this->info("Route added to " . basename($targetFile));

        return self::SUCCESS;
    }

    private function adminPage() {}
}
