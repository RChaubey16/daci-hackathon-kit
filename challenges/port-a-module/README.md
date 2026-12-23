# Open track: port a module to tools

Thousands of Drupal modules do useful things that agents and automations can't reach yet, because the module has no tools.

**Pick a module and add one or two tools to it.** Then offer them to the module as a merge request. You don't need a product idea, so it's a good first contribution.

## Minimum demo

Show this live, in 3 minutes:

1. Say what the module does, and what an agent couldn't do before.
2. Ask your coding agent to use your new tool.
3. Run the same tool inside Drupal with ECA.
4. Show your merge request.

## Pick a module

None of these had tools on 23 December 2026. Look again before you start, because someone may have begun.

**Already on your site, so the quickest to start**

| Module | A first tool to try |
| --- | --- |
| [Redirect](https://www.drupal.org/project/redirect) | Find where an old address leads |
| [Simple XML Sitemap](https://www.drupal.org/project/simple_sitemap) | Say whether a page is in the sitemap |
| [Scheduler](https://www.drupal.org/project/scheduler) | List what will be published this week |
| [Trash](https://www.drupal.org/project/trash) | List what's in the trash |

**Somebody has already asked for tools**

| Module | The request |
| --- | --- |
| [Entity Usage](https://www.drupal.org/project/entity_usage): shows where content is used | [#3626990](https://git.drupalcode.org/project/entity_usage/-/work_items/3626990) |
| [String Overrides](https://www.drupal.org/project/stringoverrides): changes words in the interface | [#3619107](https://git.drupalcode.org/project/stringoverrides/-/work_items/3619107) |
| [Media Image Metadata](https://www.drupal.org/project/media_image_metadata): reads details stored in photos | [#3565157](https://git.drupalcode.org/project/media_image_metadata/-/work_items/3565157) |
| [Upgrade Status](https://www.drupal.org/project/upgrade_status): checks if a site is ready for the next Drupal. The largest one here | [#3635660](https://git.drupalcode.org/project/upgrade_status/-/work_items/3635660) |

**Others**

| Module | A first tool to try |
| --- | --- |
| [Content Lock](https://www.drupal.org/project/content_lock) | Say who is editing a page now |
| [Quick Node Clone](https://www.drupal.org/project/quick_node_clone) | Copy a page as a draft |

To add one that isn't on your site: `ddev composer require drupal/<module>`, then `ddev drush pm:install <module>`.

## How to work

1. **Read the module's issues** and find the one about tools. If there isn't one, open it, and say what you plan to add.
2. **Get the code.** On the issue, create a fork, and copy the Git commands it shows you. Work in `web/modules/contrib/<module>`.
3. **Add your tool** in the module's `src/Plugin/tool/Tool/` folder. Start from [`CheckPageTool.php`](../../team-template/src/Plugin/tool/Tool/CheckPageTool.php).
4. **Try it** in Tool Explorer, then with your agent and ECA. Use the [team template](../../team-template/) for the recipe and the write-up. The tool itself goes in the module.
5. **Open the merge request.**

## Good to know

- **Start with a tool that only reads.** It's safer, quicker to finish, and easier for a maintainer to accept.
- **Use what the module already has.** Call its services instead of copying its code.
- **Use the module's own permissions** in your access check.
- **The module must still work without the Tool API.** Don't make it a requirement.
- **Maintainers are volunteers.** Write the issue and merge request in your own words, say if you used AI, and don't expect an answer today.

## Agree with your mentor first

1. Which module, and which one tool?
2. Does it exist already, in the module or in Tool Belt?
3. Which permission should it check?

## If you have time

- Add a test for your tool.
- Write down what the Tool API made easy, and what it made hard.
