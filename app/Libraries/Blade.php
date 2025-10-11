<?php

namespace App\Libraries;

use eftec\bladeone\BladeOne;

class Blade
{
    private BladeOne $blade;

    /** Global (dibagikan ke SEMUA view) */
    private static array $shared = [];

    /** Global per-request (dibagikan selama request ini saja) */
    private array $globals = [];

    public function __construct()
    {
        $views = APPPATH . 'Views';
        $cache = WRITEPATH . 'cache';
        $this->blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);
    }

    /** Singleton (opsional, biar gampang dipanggil) */
    private static ?self $instance = null;
    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    /** Share GLOBAL sekali untuk semua view (persist antar request jika dipanggil tiap boot) */
    public function share(string $key, mixed $value): self
    {
        self::$shared[$key] = $value;
        return $this;
    }

    /** Share GLOBAL banyak sekaligus */
    public function shares(array $data): self
    {
        self::$shared = array_merge(self::$shared, $data);
        return $this;
    }

    /** Set data global untuk REQUEST saat ini saja */
    public function withGlobals(array $data): self
    {
        $this->globals = array_merge($this->globals, $data);
        return $this;
    }

    /** Render view Blade */
    public function render(string $view, array $data = [])
    {
        $payload = array_merge(self::$shared, $this->globals, $data);
        echo $this->blade->run($view, $payload);
    }
}
