<?php

declare(strict_types=1);

namespace Drupal\Tests\yse_views_exposed_form\Kernel;

use Drupal\Component\Utility\Html;
use Drupal\Tests\views\Kernel\ViewsKernelTestBase;
use Drupal\views\Plugin\views\exposed_form\ExposedFormPluginInterface;
use Drupal\views\Views;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the labels of text boxes in exposed forms.
 */
#[Group('yse_views_exposed_form')]
#[RunTestsInSeparateProcesses]
class ExposedFormLabelTest extends ViewsKernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['yse_views_exposed_form'];

  /**
   * {@inheritdoc}
   */
  public static $testViews = ['test_view'];

  /**
   * Renders the exposed form of a view with one exposed filter.
   *
   * @param string $field
   *   The field to filter by, also used as the filter's identifier.
   * @param string $plugin_id
   *   The filter plugin.
   * @param bool $expose_operator
   *   Whether visitors can choose the operator.
   * @param string $operator
   *   The filter's operator.
   * @param string $table
   *   The table of the field.
   *
   * @return \DOMXPath
   *   The rendered form.
   */
  protected function renderForm(string $field, string $plugin_id, bool $expose_operator, string $operator = '=', string $table = 'views_test_data'): \DOMXPath {
    $view = Views::getView('test_view');
    $view->setDisplay();
    $view->displayHandlers->get('default')->overrideOption('filters', [
      $field => [
        'id' => $field,
        'table' => $table,
        'field' => $field,
        'plugin_id' => $plugin_id,
        'relationship' => 'none',
        'operator' => $operator,
        'exposed' => TRUE,
        'expose' => [
          'identifier' => $field,
          'label' => 'Filter label',
          'use_operator' => $expose_operator,
          'operator_id' => $expose_operator ? $field . '_op' : '',
          'operator' => $field . '_op',
        ],
      ],
    ]);
    $view->initHandlers();
    $plugin = $view->display_handler->getPlugin('exposed_form');
    $this->assertInstanceOf(ExposedFormPluginInterface::class, $plugin);
    $form = $plugin->renderExposedForm();
    $html = (string) $this->container->get('renderer')->renderInIsolation($form);
    return new \DOMXPath(Html::load($html));
  }

  /**
   * Checks the label of a form input.
   *
   * @param \DOMXPath $xpath
   *   The rendered form.
   * @param string $name
   *   The name attribute of the input.
   * @param string|null $text
   *   The expected label, or NULL if there should be none.
   * @param bool $hidden
   *   Whether only screen readers should get the label.
   */
  protected function assertLabel(\DOMXPath $xpath, string $name, ?string $text, bool $hidden = FALSE): void {
    $inputs = $xpath->query("//*[@name='$name']");
    $this->assertCount(1, $inputs);
    $input = $inputs->item(0);
    $this->assertInstanceOf(\DOMElement::class, $input);
    $labels = $xpath->query("//label[@for='{$input->getAttribute('id')}']");
    if ($text === NULL) {
      $this->assertCount(0, $labels);
      return;
    }
    $this->assertCount(1, $labels);
    $label = $labels->item(0);
    $this->assertInstanceOf(\DOMElement::class, $label);
    $this->assertSame($text, trim($label->textContent, " \n"));
    $this->assertSame($hidden, str_contains($label->getAttribute('class'), 'visually-hidden'));
  }

  /**
   * Tests that a text box next to an operator gets a hidden label.
   */
  public function testTextWithOperator(): void {
    $form = $this->renderForm('name', 'string', TRUE);
    $this->assertSame('Filter label', trim($form->query('//fieldset/legend')->item(0)->textContent, " \n"));
    $this->assertLabel($form, 'name', 'Text Entry', TRUE);
    $this->assertLabel($form, 'name_op', 'Operator', TRUE);
  }

  /**
   * Tests that a text box without an operator keeps its visible label.
   */
  public function testTextWithoutOperator(): void {
    $form = $this->renderForm('name', 'string', FALSE);
    $this->assertCount(0, $form->query('//fieldset'));
    $this->assertLabel($form, 'name', 'Filter label');
  }

  /**
   * Tests that number filters are not changed.
   *
   * Their inputs are one level deeper in the form, where the module does not
   * look, so the first one has no label.
   */
  public function testNumberWithOperator(): void {
    $form = $this->renderForm('age', 'numeric', TRUE);
    $this->assertLabel($form, 'age[value]', NULL);
    $this->assertLabel($form, 'age[min]', 'Minimum');
    $this->assertLabel($form, 'age[max]', 'Maximum');
  }

  /**
   * Tests that autocomplete filters are not changed.
   */
  public function testAutocompleteWithOperator(): void {
    $form = $this->renderForm('uid', 'user_name', TRUE, 'in', 'users_field_data');
    $this->assertCount(1, $form->query("//fieldset//div[contains(@class, 'form-type-entity-autocomplete')]"));
    $this->assertLabel($form, 'uid', NULL);
  }

  /**
   * Tests a fieldset without an operator.
   */
  public function testNumberRange(): void {
    $form = $this->renderForm('age', 'numeric', FALSE, 'between');
    $this->assertCount(1, $form->query('//fieldset'));
    $this->assertLabel($form, 'age[min]', 'Minimum');
    $this->assertLabel($form, 'age[max]', 'Maximum');
  }

}
