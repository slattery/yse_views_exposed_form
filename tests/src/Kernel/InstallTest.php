<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_exposed_form\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests installing and uninstalling the module.
 */
#[Group('yse_views_exposed_form')]
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user'];

  /**
   * Tests that the module can be installed and uninstalled.
   */
  public function testInstallUninstall(): void {
    $this->installEntitySchema('user');
    $this->installSchema('user', ['users_data']);

    $this->container->get('module_installer')->install(['yse_views_exposed_form']);
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('yse_views_exposed_form'));
    $this->assertTrue(\Drupal::moduleHandler()->moduleExists('views'));

    \Drupal::service('module_installer')->uninstall(['yse_views_exposed_form']);
    $this->assertFalse(\Drupal::moduleHandler()->moduleExists('yse_views_exposed_form'));
  }

}
