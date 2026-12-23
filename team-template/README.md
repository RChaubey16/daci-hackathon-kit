# Team tools

What does your tool do, and who does it help? Replace this with your answer.

## Start

1. **Copy everything in this folder** into your team's new repository. One person does steps 1 to 3.
2. **Give it your team's name**, once, before anything else. This example uses `chai_coders`:

   ```sh
   bash rename.sh chai_coders
   ```

3. **Commit and push**, so your teammates get the same name.
4. **Everyone adds it to their own site.** GitHub only stores the code: Drupal can run it once it's in `web/modules/custom/`. In your site's folder:

   ```sh
   git clone <your-repository> web/modules/custom/chai_coders
   ddev drush cr
   ddev drush recipe modules/custom/chai_coders/recipe
   ddev drush cr
   ```

   The `recipe` line turns on your team's tool and shows it to coding agents. The first `cr` lets Drupal find the new module. Without it, the recipe fails with "Validation errors were found".

5. **Try it.** Restart your agent and ask: "Which pages need an editor's attention?" Then edit a page in Drupal and save it: the same tool runs and shows its result.

**From then on:** commit and push from `web/modules/custom/chai_coders`. To get a teammate's changes, run `git pull` there, then `ddev drush cr` in your site.

## What's here

| File | What it is |
| --- | --- |
| `src/Plugin/tool/Tool/CheckPageTool.php` | The example tool. Read it first |
| `recipe/recipe.yml` | Installs everything, and lists which tools agents can run |
| `recipe/config/` | An ECA model that runs the tool when a page is saved |
| `WRITEUP.md` | Your write-up, due at 16:30 |

## Add your own tool

1. **Generate it.** It asks a few questions, and writes the tool and its tests:

   ```sh
   ddev drush generate plugin:tool
   ```

   Or ask your agent: the site has Tool API's own `create-tool-plugins` skill.
2. **Fill in** the inputs, the outputs, what it does, and `checkAccess()`. A new tool refuses to run until you write that check.
3. **Run it** in Tool Explorer: `ddev drush cr`, then `/admin/config/development/tool-explorer`.
4. **Let agents run it.** Copy the `check_page` entry in `recipe/recipe.yml`, change its ID in all three places, and apply the recipe again.
5. **Let Drupal run it.** Build an ECA model at `/admin/config/workflow/eca`, then save it in your recipe:

   ```sh
   ddev drush config:get eca.eca.<model-id> > web/modules/custom/chai_coders/recipe/config/eca.eca.<model-id>.yml
   ```

   Delete the `uuid` and `_core` lines from that file.

Changed a model that's already in the recipe? Applying the recipe again won't update it on a site that has it. Test on a fresh site, as below.

**One thing to avoid:** an ECA model can also *be* a tool. Don't make that same model call another tool, because it can break the site's cache rebuild ([known issue](https://git.drupalcode.org/project/eca_tool/-/work_items/3589890)). Use two models.

## Before you submit

Install it on a clean site, as a judge would. **This removes the content you added to the site.** In the folder that holds `my-site`:

```sh
bash daci-hackathon-kit/reset-site.sh my-site
cd my-site
ddev drush cr && ddev drush recipe modules/custom/chai_coders/recipe && ddev drush cr
```

If your recipe needs a module that isn't in the starter, or your challenge's sample content, say so at the top of this README, with the commands.

Then push, check that the repository is public, and submit its link.
