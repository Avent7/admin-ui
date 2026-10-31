<?php

namespace Avent7\AdminUi\Console;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'admin-ui:install {--force : Sobrescreve arquivos já publicados}';

    protected $description = 'Publica o config e o CSS pré-compilado do admin-ui';

    public function handle()
    {
        $force = (bool) $this->option('force');

        $this->call('vendor:publish', ['--tag' => 'admin-ui-config', '--force' => $force]);
        $this->call('vendor:publish', ['--tag' => 'admin-ui-assets', '--force' => $force]);

        $this->line('');
        $this->info('admin-ui instalado. Próximos passos:');
        $this->line('  1. Edite config/admin-ui.php (nome, logo, cor, menu, rotas).');
        $this->line('  2. Nas views: @extends(\'admin-ui::layouts.app\') com @section(\'title\') e @section(\'content\').');
        $this->line('  3. Para usar classes Tailwind suas nas telas, siga a seção "Build próprio" do README.');

        return 0;
    }
}
