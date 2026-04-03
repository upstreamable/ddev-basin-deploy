<?php

namespace Basin\Command;

use Symfony\Component\Console\Application;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Process\Process;

#[AsCommand(name: 'deploy:release')]
class DeployRelease
{
    public function __invoke(
        OutputInterface $output,
        #[Argument('The environment to deploy.')] string $environment = 'production',
    ): int {
        $output->writeln('Deploying ' . $environment);
        $process = new Process(
            [
                'ansible-playbook',
                getenv('DDEV_APPROOT') . '/.ddev/basin-deploy/playbook.yaml',
                '--inventory=' . getenv('ANSIBLE_REMOTE_HOST') . ',',
            ],
            getenv('DDEV_APPROOT'),
            ['DDEV_ANSIBLE_ENVIRONMENT' => $environment]
        );
        $process->setTimeout(600);
        // Output original colors
        $process->setTty(true);
        $process->run(function ($type, $buffer) use ($output) {
            // Streams stdout live
            $output->write($buffer);
        });

        return $process->getExitCode();
    }

}
