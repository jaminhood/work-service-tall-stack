<?php

use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use App\Models\Applicant;
use App\Enums\{CoursesEnum, EmailTypeEnum};
use Flux\Flux;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $course = '';
    public $receipt;

    public function setCourse(string $course)
    {
        $this->course = $course;
        Flux::modal('course-apply')->show();
    }

    public function submit()
    {
        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'course' => 'required|in:' . implode(',', array_column(CoursesEnum::cases(), 'name')),
            'receipt' => 'required|file|mimes:pdf,png,jpg,jpeg|max:5120',
        ]);

        $receiptPath = $this->receipt->store('receipts', 'public');

        $applicant = Applicant::where('email', $this->email)->first();

        if (!$applicant) {
            $applicant = Applicant::create([
                'name' => $this->name,
                'email' => $this->email,
                'course' => CoursesEnum::fromName($this->course),
                'duration' => '3 Months',
                'receipt_path' => $receiptPath,
                'cohort' => 2,
            ]);
        } else {
            $applicant->name = $this->name;
            $applicant->email = $this->email;
            $applicant->course = CoursesEnum::fromName($this->course);
            $applicant->receipt_path = $receiptPath;
            $applicant->save();
        }

        $this->reset(['name', 'email', 'course', 'receipt']);
        Flux::modal('course-apply')->close();
        Flux::toast(heading: 'Success', text: 'Application sent successfully', variant: 'success');
    }
}; ?>

<x-section
    class="items-center flex justify-center relative z-0 border-y border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
    <flux:separator class="[&~span]:text-2xl!" text="{{ __('Be part of our upcoming Training Program') }}" />
    <div class="grid sm:grid-cols-2 gap-8 w-full mt-20">
        <div class="flex flex-col gap-8">
            @foreach (CoursesEnum::cases() as $course)
                <flux:card size="sm" wire:click="setCourse('{{ $course->name }}')"
                    class="hover:bg-zinc-50 dark:hover:bg-zinc-700 cursor-pointer">
                    <flux:heading class="flex items-center gap-2">
                        {{ __($course->value) }}
                        <flux:icon name="arrow-up-right" class="ml-auto text-zinc-400" variant="micro" />
                    </flux:heading>
                </flux:card>
            @endforeach
        </div>
        <div class="relative flex rounded-xl overflow-hidden border border-neutral-200 dark:border-neutral-700">
            <div class="h-120 flex-1 relative z-0">
                <img src="https://i.pinimg.com/736x/03/b5/96/03b59643eca2e1bca8281f91e690ac3a.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
            </div>
            <div class="h-120 relative flex-1 z-0 hidden md:block">
                <img src="https://i.pinimg.com/736x/48/ff/df/48ffdf12a6f73603bee2a70846b70622.jpg"
                    class="absolute inset-0 w-full h-full object-cover -z-10">
            </div>
            <flux:modal name="course-apply" class="md:w-96">
                <div class="space-y-6">
                    <div>
                        <flux:heading size="lg">
                            {{ __('Apply Now') }}
                        </flux:heading>
                        <flux:text class="my-2 text-xs">
                            {{ __('To apply please fill the form below, we would be sending you an email on the next step.') }}
                        </flux:text>
                        <flux:text class="my-2 text-xs">
                            <strong>{{ __('Note:') }}</strong>
                            {{ __(' The registration fee is 70,000 naira only (A one-time payment), affiliations can be discussed through emails') }}
                        </flux:text>
                    </div>
                    <flux:input type="text" label="Fullname" wire:model='name' badge="required" required />
                    <flux:input type="email" label="Email" badge="required" wire:model='email' required />

                    <flux:select wire:model="course" required :label="__('Course')" placeholder="Choose a course...">
                        @foreach (CoursesEnum::cases() as $course)
                            <flux:select.option value="{{ $course->name }}">{{ $course->value }}</flux:select.option>
                        @endforeach
                    </flux:select>

                    <div
                        class="rounded-lg border border-zinc-300/50 dark:border-zinc-700/50 bg-zinc-200/40 dark:bg-zinc-800/40 p-4 mb-5 space-y-2.5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-zinc-500 mb-3">Payment Details
                        </p>

                        <div class="flex items-center justify-between gap-4" x-data="{ copied: false }">
                            <span class="text-xs text-zinc-500 shrink-0">Account Number</span>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-sm font-mono font-medium text-zinc-500 tracking-wider">5073720757</span>
                                <button type="button"
                                    x-on:click="
                                    navigator.clipboard.writeText('5073720757');
                                    copied = true;
                                    setTimeout(() => copied = false, 2000)"
                                    class="flex items-center gap-1 px-2 py-1 rounded-md bg-zinc-700/60 hover:bg-zinc-600/60 transition-colors">
                                    <template x-if="copied">
                                        <span class="flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-green-400"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                            <span class="text-xs text-green-400 font-medium">Copied</span>
                                        </span>
                                    </template>
                                    <template x-if="!copied">
                                        <span class="flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-zinc-400"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="9" y="9" width="13" height="13" rx="2"
                                                    ry="2" />
                                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                            </svg>
                                            <span class="text-xs text-zinc-300 font-medium">Copy</span>
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-xs text-zinc-500 shrink-0">Account Name</span>
                            <span class="text-sm font-medium text-zinc-500">Benjamin Onyebuch Ovu</span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <span class="text-xs text-zinc-500 shrink-0">Bank Name</span>
                            <span class="text-sm font-medium text-zinc-500">Moniepoint</span>
                        </div>
                    </div>

                    <flux:input type="file" label="Payment Receipt" badge="required" wire:model='receipt'
                        accept=".pdf, .png, .jpg, .jpeg" required />

                    <div class="flex">
                        <flux:spacer />
                        <flux:button type="submit" variant="primary" wire:click='submit'>Apply</flux:button>
                    </div>
                </div>
            </flux:modal>
        </div>
    </div>
</x-section>
