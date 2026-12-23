<?php

declare(strict_types=1);

namespace Drupal\team_tools\Plugin\tool\Tool;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\node\NodeInterface;
use Drupal\tool\Attribute\Tool;
use Drupal\tool\ExecutableResult;
use Drupal\tool\Tool\ToolBase;
use Drupal\tool\Tool\ToolOperation;
use Drupal\tool\TypedData\InputDefinition;
use Drupal\tool\TypedData\ListOutputDefinition;
use Drupal\tool\TypedData\OutputDefinition;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Example tool: checks one page and lists what an editor should look at.
 *
 * Read this one, then generate your own with "drush generate plugin:tool".
 * A tool has four parts: a description, inputs, outputs, and an access check.
 */
#[Tool(
  id: 'team_tools_check_page',
  label: new TranslatableMarkup('Check page'),
  // An agent picks a tool by its description. Say what it does, what it
  // returns, and what it doesn't do.
  description: new TranslatableMarkup('Checks one page for things an editor should look at: no featured image, no SEO description, or a past year in the text. Returns a list of problems. Does not change the page.'),
  // Read: this tool never changes anything.
  operation: ToolOperation::Read,
  destructive: FALSE,
  input_definitions: [
    'page' => new InputDefinition(
      data_type: 'entity:node',
      label: new TranslatableMarkup('Page'),
      description: new TranslatableMarkup('The page to check.'),
      required: TRUE,
    ),
  ],
  output_definitions: [
    'problems' => new ListOutputDefinition(
      label: new TranslatableMarkup('Problems'),
      description: new TranslatableMarkup('What to look at, one sentence each. Empty if nothing was found.'),
      item_definition: new OutputDefinition(
        data_type: 'string',
        label: new TranslatableMarkup('Problem'),
        description: new TranslatableMarkup('One thing to look at.'),
      ),
    ),
  ],
)]
final class CheckPageTool extends ToolBase {

  /**
   * The time service.
   */
  protected TimeInterface $time;

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    // The constructor is final, so services are added here.
    $instance = parent::create($container, $configuration, $plugin_id, $plugin_definition);
    $instance->time = $container->get('datetime.time');
    return $instance;
  }

  /**
   * {@inheritdoc}
   */
  protected function doExecute(array $values): ExecutableResult {
    $page = $values['page'];
    if (!$page instanceof NodeInterface) {
      return ExecutableResult::failure($this->t('This tool only checks pages.'));
    }

    $problems = [];
    if ($page->hasField('field_featured_image') && $page->get('field_featured_image')->isEmpty()) {
      $problems[] = (string) $this->t('It has no featured image.');
    }
    if ($page->hasField('field_seo_description') && $page->get('field_seo_description')->isEmpty()) {
      $problems[] = (string) $this->t('It has no SEO description.');
    }
    $text = $page->hasField('field_content') ? strip_tags((string) $page->get('field_content')->value) : '';
    $this_year = (int) date('Y', $this->time->getRequestTime());
    preg_match_all('/\b20\d{2}\b/', $text, $matches);
    foreach (array_unique($matches[0]) as $year) {
      if ((int) $year < $this_year) {
        $problems[] = (string) $this->t('It mentions @year. Check that it is still right.', ['@year' => $year]);
      }
    }

    $title = $page->label();
    return ExecutableResult::success(
      $problems
        ? $this->t('"@title" needs a look: @problems', ['@title' => $title, '@problems' => implode(' ', $problems)])
        : $this->t('"@title" looks fine.', ['@title' => $title]),
      ['problems' => $problems],
    );
  }

  /**
   * {@inheritdoc}
   */
  protected function checkAccess(array $values, AccountInterface $account, bool $return_as_object = FALSE): bool|AccessResultInterface {
    // Whoever may view the page may check it. A tool that changes a page
    // checks "update" instead. Never return "allowed" just to make it work.
    $access = $values['page'] instanceof NodeInterface
      ? $values['page']->access('view', $account, TRUE)
      : AccessResult::forbidden('This tool only checks pages.');
    return $return_as_object ? $access : $access->isAllowed();
  }

}
