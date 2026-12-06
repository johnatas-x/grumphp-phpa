<?php

declare(strict_types=1);

namespace GrumphpPhpa;

use GrumPHP\Runner\TaskResult;
use GrumPHP\Runner\TaskResultInterface;
use GrumPHP\Task\AbstractExternalTask;
use GrumPHP\Task\Config\ConfigOptionsResolver;
use GrumPHP\Task\Context\ContextInterface;
use GrumPHP\Task\Context\GitPreCommitContext;
use GrumPHP\Task\Context\RunContext;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Runs PHP Assumptions (phpa) on a path.
 */
final class Phpa extends AbstractExternalTask
{
    public static function getConfigurableOptions(): ConfigOptionsResolver
    {
        $resolver = new OptionsResolver();

        $resolver->setDefaults([
            'path' => '',
            'exclude' => [],
            'extensions' => [],
        ]);

        $resolver->addAllowedTypes('path', ['string']);
        $resolver->addAllowedTypes('exclude', ['array']);
        $resolver->addAllowedTypes('extensions', ['array']);

        return ConfigOptionsResolver::fromOptionsResolver($resolver);
    }

    public function canRunInContext(ContextInterface $context): bool
    {
        return $context instanceof GitPreCommitContext || $context instanceof RunContext;
    }

    public function run(ContextInterface $context): TaskResultInterface
    {
        $config = $this->getConfig()->getOptions();

        if ($config['path'] === '') {
            return TaskResult::createSkipped($this, $context);
        }

        // phpa crashes on paths that don't exist: only pass existing ones.
        $exclude = array_values(array_filter($config['exclude'], 'file_exists'));

        $arguments = $this->processBuilder->createArgumentsForCommand('phpa');
        $arguments->add($config['path']);
        $arguments->addOptionalCommaSeparatedArgument('--exclude=%s', $exclude);
        $arguments->addOptionalCommaSeparatedArgument('--extensions=%s', $config['extensions']);

        $process = $this->processBuilder->buildProcess($arguments);
        $process->run();

        if (!$process->isSuccessful()) {
            return TaskResult::createFailed($this, $context, $this->formatter->format($process));
        }

        return TaskResult::createPassed($this, $context);
    }
}
