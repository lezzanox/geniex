<?php

namespace App\Jobs;

use App\Models\Mikrotik;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use App\Services\Routerboard\Ppp\SecretService;

class ActivationCustomerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Mikrotik $mikrotik;
    private string $profile;
    private string $comment;
    private string $serviceName;
    private string $username;
    private string $password;
    private SecretService $SecretService;

    /**
     * Create a new job instance.
     */
    public function __construct(Mikrotik $mikrotik, string $username, string $password, string $serviceName, string $profile, string $comment)
    {
        $this->mikrotik = $mikrotik;
        $this->username = $username;
        $this->password = $password;
        $this->serviceName = $serviceName;
        $this->profile = $profile;
        $this->comment = $comment;
        $this->SecretService = app(SecretService::class);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $createSecret = $this->SecretService->createSecret($this->mikrotik, $this->username, $this->password, $this->serviceName, $this->profile, $this->comment);
        //$this->SecretService->enableSecret($this->mikrotik, $this->username);
    }
}
