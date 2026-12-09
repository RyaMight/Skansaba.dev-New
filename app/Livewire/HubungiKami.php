<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use App\Models\GlobalSetting;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Hubungi Kami - Skansaba.dev')]
class HubungiKami extends Component
{
    #[Validate('required|min:3|max:100')]
    public string $name = '';

    #[Validate('required|email|max:100')]
    public string $email = '';

    #[Validate('required|min:10|max:1000')]
    public string $message = '';

    /**
     * Honeypot anti-spam: field tersembunyi yang hanya diisi oleh bot.
     */
    public string $website = '';

    public string $successMessage = '';

    public function submitMessage(): void
    {
        $this->successMessage = '';
        $this->resetErrorBag('form');

        // Jika honeypot terisi, anggap spam bot — jangan simpan ke DB
        if (trim($this->website) !== '') {
            $this->successMessage = __('Pesan Anda berhasil terkirim! Kami akan menghubungi Anda segera.');
            $this->reset(['name', 'email', 'message', 'website']);

            return;
        }

        // Batasi pengiriman pesan maksimal 3 kali per 10 menit per IP
        $rateKey = 'contact-message:'.request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 3)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $minutes = max(1, (int) ceil($seconds / 60));
            $this->addError('form', "Terlalu banyak pesan dikirim dari perangkat ini. Silakan coba lagi dalam {$minutes} menit.");

            return;
        }

        $this->validate();

        try {
            RateLimiter::hit($rateKey, 600);

            ContactMessage::create([
                'name' => trim($this->name),
                'email' => mb_strtolower(trim($this->email)),
                'message' => trim($this->message),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $this->successMessage = __('Pesan Anda berhasil terkirim! Kami akan menghubungi Anda segera.');
            $this->reset(['name', 'email', 'message', 'website']);

            $this->dispatch('message-sent');
        } catch (\Throwable) {
            $this->addError('form', __('Terjadi kesalahan. Silakan coba lagi.'));
        }
    }

    public function render()
    {
        $globalSettings = GlobalSetting::instance();

        return view('livewire.hubungi-kami', [
            'globalSettings' => $globalSettings,
        ]);
    }
}
