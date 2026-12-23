# Challenge 3: Answer-Ready Content

People now ask AI assistants instead of reading ten search results. Old, repeated or badly structured pages lead to wrong answers, and most teams can't tell which of their pages are the problem.

**Build a tool that scores a page against a guide you publish.** It explains the score, and suggests improvements that help human readers too.

## Minimum demo

Show this live, in 3 minutes:

1. Show your scoring guide. It fits on one screen.
2. Score a strong page and a weak one, and show why each got its score.
3. Improve the weak page in Drupal, and score it again.
4. Score every sample page from the command line.
5. Ask your coding agent which page to fix first, and why.

## Get the sample pages

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/3-answer-ready-content/recipe recipes/challenge_3
ddev drush cr
ddev drush recipe ../recipes/challenge_3
ddev drush cr
```

This adds five published pages. Log in as `editor` (password `editor`) and find them at `/admin/content`.

| Page | What your score should notice |
| --- | --- |
| How do I apply for a building permit? | Strong: the answer comes first, with clear headings and sources |
| Information | Weak: one long sentence, no headings, and a title that says nothing |
| Parking permit fees, and Cost of parking permits | Almost the same page twice, with **different prices** |
| Water supply timings | Last changed in 2021, and still talks about the lockdown |

## Already on your site

- **SEO fields**, Metatag, and Yoast's SEO analysis on the edit form.
- **Drush**, which can run any tool. To run one that needs a page, load the page first, then pass on the handle it prints:

  ```sh
  ddev drush tool:run tool_belt:entity_load_by_id --uid=1 --input='{"entity_type_id":"node","entity_id":"3"}'
  ddev drush tool:run <your-tool-id> --uid=1 --input=page=<handle>
  ```

- **ECA**, to run the score when a page is saved.

## Good to know

- **Publish the guide first, then write the code.** If you can't explain a rule to an editor, leave it out.
- **Four or five rules are enough.** You could cover structure, sources, freshness, repeats, and structured data.
- **Repeats need a different kind of check.** One page can't tell you it's a copy, so your tool has to look at the others.
- **Give the same page the same score every time.** If you use AI for part of the score, show which part.
- **Schema.org data needs another module.** Try the simpler rules first.

## Agree with your mentor first

1. Which rules are in your guide, and how much does each count?
2. How do you score many pages: a loop over your tool, or a second tool?
3. What does an editor see: a number, a list, or both?

## If you have time

- Show one report for the whole site.
- Send each problem to the page's author with ECA.
