# Challenge 2: Living Summaries

One summary rarely suits every reader. Worse, when the article changes, its summaries don't, and nobody notices.

**Build summaries that know when they're out of date.** Each one remembers which version of the article it was written from. When the article changes, Drupal flags it for review.

## Minimum demo

Show this live, in 3 minutes:

1. Ask your coding agent for three summaries of one article: for a reader, for a manager, and for social media. Your tool saves them with the article.
2. Show in Drupal which version each summary was written from.
3. Edit a fact in the article and save it.
4. The three summaries are now flagged for review.

## Get the sample articles

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/2-living-summaries/recipe recipes/challenge_2
ddev drush cr
ddev drush recipe ../recipes/challenge_2
ddev drush cr
```

This adds three published articles. Log in as `editor` (password `editor`) and find them at `/admin/content`.

| Article | An edit that makes its summaries wrong |
| --- | --- |
| Night buses start on three city routes | The ticket costs ₹30, not ₹20 |
| A school kitchen garden that feeds 240 children | The garden feeds 180 children |
| New rainwater rules for apartment buildings | The rule starts at 50 flats, not 20 |

## Already on your site

- **Revisions.** Every time a page is saved, Drupal keeps the old version and gives the new one its own number.
- **ECA**, which can run your tool when a page is saved.
- **Tool Belt's tools** for finding pages. See them all in Tool Explorer.

## Good to know

- **Your coding agent can write the summary.** It reads the article, writes the text, and passes it to your tool, which saves it. You don't need an AI model inside Drupal.
- **The agent has no tool to edit pages, and it doesn't need one.** Give your save tool its own permission, and grant that permission to the `agent` role in your recipe.
- **Saving a summary can look like an edit.** If you store summaries on the article itself, saving one also makes a new version and runs your ECA model. Make sure it doesn't flag the summary you just saved.
- **There's no place for summaries yet.** Adding one is part of the challenge.

## Agree with your mentor first

1. Where will the summaries live: on the article, or as separate content?
2. Which edits should flag a summary: any change, or only some?
3. How does an editor say "this one is still right"?

## If you have time

- Show which part of the edit made a summary out of date.
- Add a summary in another language.
