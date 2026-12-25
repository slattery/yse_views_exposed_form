<?php

declare(strict_types=1);

namespace Drupal\yse_views_exposed_form\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for yse_views_exposed_form.
 */
class YseViewsExposedFormHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.yse_views_exposed_form') {
      return NULL;
    }
    $topic = Url::fromRoute('help.help_topic', ['id' => 'yse_views_exposed_form.labels']);
    return '<h2>' . $this->t('About') . '</h2>'
      . '<p>' . $this->t('The YSE Views Exposed Form module adds a hidden label to text filters if visitors can choose the operator. See <a href=":topic">Labels in exposed forms</a> for details.', [':topic' => $topic->toString()]) . '</p>';
  }

}
