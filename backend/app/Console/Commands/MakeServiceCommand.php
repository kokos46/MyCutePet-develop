<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Console\GeneratorCommand;

class MakeServiceCommand extends GeneratorCommand
{
    // Название команды в консоли
    protected $name = 'make:service';

    // Описание команды
    protected $description = 'Create a new service class';

    // Тип создаваемого класса (для сообщений об успехе)
    protected $type = 'Service';

    // Указываем путь к шаблону (stub)
    protected function getStub()
    {
        return __DIR__ . '/stubs/service.stub';
    }

    // Указываем стандартное пространство имен
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace . '\Services';
    }
}
