# Challenge 4: Multilingual Change Radar

An editor fixes a typo on the English page. Does the Hindi page need work? What if they changed the price? Today someone has to read both to find out, so translations quietly go wrong.

**Build a tool that tells a small fix from a real change,** and asks translators for help only when it matters.

## Minimum demo

Show this live, in 3 minutes:

1. Fix a typo on an English page and save it. No translation work appears.
2. Change a fact on the same page and save it. The Hindi and Marathi translations are now marked as needing work, with the reason.
3. Run your glossary tool on a translation. It finds a word that isn't the approved one.
4. Ask your coding agent which translations need work.

## Get the sample pages

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/4-multilingual-change-radar/recipe recipes/challenge_4
ddev drush cr
ddev drush recipe ../recipes/challenge_4
ddev drush cr
```

This adds Hindi and Marathi, three translated pages, and a glossary of three approved terms. Log in as `editor` (password `editor`) and find the pages at `/admin/content`. The translations are at `/hi/…` and `/mr/…`. To see the glossary, log in as `admin` (password `admin`) and go to `/admin/structure/taxonomy/manage/glossary/overview`.

| Page | Already wrong in it |
| --- | --- |
| Join the city library | Nothing |
| Visit the city museum | The Hindi page has the old ticket price: ₹100, not ₹150 |
| Lost your library card? | The Marathi text uses "वाचक ओळखपत्र" for "library card". The glossary says "ग्रंथालय कार्ड" |

## Already on your site

- **Translations** of pages and glossary terms.
- **Revisions.** Every save keeps the old version, so your tool can compare the two.
- **ECA**, to run your tool when a page is saved.

## Good to know

- **Drupal's own "outdated" flag doesn't work here.** Drupal turns it off for pages with draft and published states, like these. Decide where your tool records that a translation needs work.
- **Start with simple rules.** A changed number, date or price is almost always a real change. One letter usually isn't.
- **Saving a translation also saves the page.** Make sure that finishing a translation doesn't ask for more translation work.
- **Your agent can't read translations yet.** Tool Belt's translation tool only works for people who can edit the page. Let your own tool return what the agent needs.
- **Nobody on the team reads Hindi or Marathi?** You can still do this one. Numbers and glossary terms can be compared without knowing the language.

## Agree with your mentor first

1. What counts as a real change? Write down three examples of each kind.
2. Where will you record that a translation needs work?
3. What does the translator see?

## If you have time

- Show how sure your tool is about each change.
- Check glossary terms whenever a translation is saved.
