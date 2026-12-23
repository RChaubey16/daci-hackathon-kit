# Challenge 6: Agentic ChangeSets

**The hardest challenge.** Pick it if someone on the team knows Drupal well.

An agent can change a page. But real jobs touch many pages, and nobody wants to approve them one by one, or find out later that one was missed.

**Build a way to review an agent's changes as one set.** A person sees everything together, approves it once, and can undo it all.

## Minimum demo

Show this live, in 3 minutes:

1. Tell your coding agent: "The library now closes at 19:00. Update every page that mentions it." It proposes three changes.
2. Show that the live site hasn't changed.
3. Show the whole set on one screen or in one message: what each page said, and what it will say.
4. Approve it. All three pages change together.
5. Undo it. All three go back.

## Get the sample pages

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/6-agentic-changesets/recipe recipes/challenge_6
ddev drush cr
ddev drush recipe ../recipes/challenge_6
ddev drush cr
```

Undo needs one more module:

```sh
ddev composer require drupal/wse:3.0.0-alpha7
ddev drush pm:install wse -y
ddev drush cr
```

Then **restart your coding agent**, so it finds the new tools. Log in as `editor` (password `editor`) and find the pages at `/admin/content`.

| Page | Where it gives the closing time |
| --- | --- |
| Library opening hours | In the description and in the text |
| Visit the library | In the text |
| Events at the library | In the book club's end time |

## Already on your site

Much of the plumbing works already. **Your work is the review:** making a set of changes easy to understand and safe to approve.

- **Workspaces**, part of Drupal: a private copy of the site where changes wait. Editors see them at `/admin/config/workflow/workspaces`.
- **The agent's tools** to create a workspace, change pages in it, and list what changed.
- **Tools for people** to publish a workspace and to undo one: `tool_belt:workspace_publish` and `tool_belt:workspace_revert`. The agent can't use them.

## Good to know

- **The agent can only edit inside a workspace it created.** On the live site, Drupal refuses. That's also why "Flag for review" is gone from its list of tools.
- **It has to create the workspace first.** If it tries to edit a page before that, Drupal can keep refusing that page until you restart the agent.
- **Never give the agent the publish tool.** Then nobody would be approving anything.
- **The list of changes only names the pages.** It doesn't show what changed. That's the gap to fill.
- **Undo is an alpha module.** Test it early in the day.

## Agree with your mentor first

1. What does a person need to see before they approve?
2. Which tool will you build, and when does ECA run it?
3. What if someone edits one of the pages while the set is waiting?

## If you have time

- Approve or undo with ECA, so it also works for changes that people make.
- Leave one change out of the set, and approve the rest.
