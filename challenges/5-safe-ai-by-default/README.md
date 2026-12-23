# Challenge 5: Safe AI by Default

What stops many organisations from using AI isn't the model. It's not knowing which data leaves their site.

Your starter site has this problem already. **Whatever a tool returns to your coding agent goes to that agent's AI provider,** and one of the drafts has personal details in it.

**Build a check that decides what an AI may see.** It lets safe text through, and removes or blocks personal details. Either way, it says why.

## Minimum demo

Show this live, in 3 minutes:

1. Ask your coding agent to summarise the science fair draft. It gets the full text.
2. Ask for the scholarship draft. Your tool removes the personal details, or refuses, and gives the reason.
3. Show that the agent can't get the same text through another tool.
4. Save the scholarship draft in Drupal. The same check tells the editor what it found.

## Get the sample drafts

In your site's folder:

```sh
cp -R ../daci-hackathon-kit/challenges/5-safe-ai-by-default/recipe recipes/challenge_5
ddev drush cr
ddev drush recipe ../recipes/challenge_5
ddev drush cr
```

This adds three drafts. Log in as `editor` (password `editor`) and find them at `/admin/content`. **All the people, numbers and addresses are made up.** Never test with real ones.

| Draft | What your check should do |
| --- | --- |
| Science fair: three projects to watch | Let it through |
| Scholarship shortlist: notes for the committee | Stop or clean it. It has names, phone numbers, emails, an address, Aadhaar and PAN numbers, income, and a health condition |
| Contact the admissions office | Let it through. It has a public phone number, a public email, and a 12-digit number that isn't an Aadhaar number |

## Already on your site

- **A leak to close.** The agent's `entity_list` tool can return the full text of any page, and in this challenge the agent may read drafts.
- **An access check in every tool**, which decides who may run it.
- **ECA**, to run your check when a page is saved.

## Good to know

- **See the leak first.** Ask your agent: "List the pages with their full text." You'll find the scholarship notes in the answer.
- **A safe tool doesn't help if the unsafe one is still there.** You can hide a tool from agents in your recipe, next to the `actions` that are already there:

  ```yaml
  mcp_server_tool_bridge.mcp_tool_config.entity_list:
    setStatus: false
  ```

- **Patterns find numbers, not meaning.** Phone and ID numbers are easy to match. Names and health details aren't, so decide what to do when you aren't sure.
- **Don't write the personal details to a log** while you're protecting them.
- **You don't need an AI model inside Drupal.** Your coding agent is the AI in this challenge.

## Agree with your mentor first

1. Which kinds of personal details will you look for?
2. When do you clean the text, and when do you refuse?
3. What does the check say, without repeating the details?

## If you have time

- Keep a log of what was allowed, cleaned or blocked, without the details themselves.
- Use different rules for different kinds of content.
- Send blocked text to a model that runs on your own computer.
