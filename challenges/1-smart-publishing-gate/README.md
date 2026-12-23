# Challenge 1: Smart Publishing Gate

Before a page goes live, an editor has to check its description, headings, images and dates. Those checks live in different places, and in a hurry they get skipped.

**Build one check that runs before publishing, tells the editor what's missing, and suggests fixes.** The editor accepts or rejects each fix. Nothing changes without them.

## Minimum demo

Show this live, in 3 minutes:

1. Open an incomplete draft.
2. Run your check inside Drupal. It lists the problems and suggests at least two fixes.
3. Accept one fix and reject another.
4. Publish the page. Only the accepted fix is on it.
5. Ask your coding agent to run **the same check** on another draft.

## Get the sample articles

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/1-smart-publishing-gate/recipe recipes/challenge_1
ddev drush cr
ddev drush recipe ../recipes/challenge_1
ddev drush cr
```

This adds four drafts. Log in as `editor` (password `editor`) and find them at `/admin/content`.

| Draft | What's wrong with it |
| --- | --- |
| Volunteer day at the city library | Nothing. Your check should pass it |
| Monsoon trekking near Pune for beginners | No image, no tags, no SEO title or description |
| How we cut our office energy use by a third | Two links that say "click here", and headings that jump from level 2 to level 4 |
| The complete, step-by-step 2024 guide to cycling to work… | Very long title and SEO description, no SEO title, old dates and prices, and an image described only by its file name |

You don't have to catch everything. **Three checks that work beat ten that nearly do.**

## Already on your site

Use these before you build your own:

- **Draft and published states.** Authors write drafts, and editors publish them. An `author` user (password `author`) only sees their own drafts, so it can't open the samples.
- **SEO fields**, and Yoast's SEO analysis on the edit form.
- **Tool Belt's tools** for loading a page, changing its fields, and reading or changing its state. See them all in Tool Explorer.
- **ECA**, to run your tool when something happens to a page.

## Good to know

- **Checking and fixing are two different tools.** The check only reads. A fix changes the page, so it needs a stricter access check.
- **ECA's "workflow transition" event runs after the page is published.** It can warn the editor, but it can't stop the page going live. To catch problems earlier, run the check when a draft is saved.
- **Your agent can read drafts here.** The recipe lets its user see unpublished pages, because this challenge needs it. That user may also edit pages, for "Flag for review", so any editing tool you share with the agent will work on every page. Think hard before you do.
- **You don't need an AI model inside Drupal.** Many good checks are plain code. If you do use one, keep its key out of your repository.

## Agree with your mentor first

1. Which three checks will you build?
2. Does your gate stop publishing, or only warn?
3. Where does the editor accept or reject a fix?

## If you have time

- Suggest better text, such as an SEO description written from the article.
- Record who accepted or rejected each fix.
- Let an editor choose which checks run.
