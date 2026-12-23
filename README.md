# DACI hackathon: read this before you come

> **Draft.** Links, versions and times are final after 10 January 2027. The setup below works once the [Tool API starter site](https://git.drupalcode.org/project/demo/-/merge_requests/120) is merged.

**Saturday 30 January 2027, IIT Bombay.** Teams of 1 to 4. You build tools that people and AI agents can both use on a Drupal site, with Drupal's new Tool API.

A **tool** is one thing Drupal can do, described clearly: what goes in, what comes out, and who may use it. Write it once, and a coding agent, an automation inside Drupal, or a person can run it.

## Your path

| When | What you do |
| --- | --- |
| At home | Set up your site and connect your coding agent. Look at the challenges |
| Morning | Form a team, pick a challenge, and agree with a mentor what you'll build |
| During the day | Build your tool in your team's own repository, and test it on your site |
| By 16:30 | Push your code and your write-up, and submit the link |
| After 16:30 | Show it working |

**Your site is where you try things. Your team's repository is what you hand in.**

## Before the day: set up (aim for 15 minutes)

You need [DDEV](https://ddev.com/get-started/) 1.25.4 or later with Docker, Git, and **your own coding agent**, such as Claude Code or Cursor, already signed in. We don't provide AI access. On Windows, do everything inside WSL2.

**1. Get the kit and the demo project,** next to each other in one new folder.

```sh
mkdir daci && cd daci
git clone https://github.com/RChaubey16/daci-hackathon-kit.git
git clone https://git.drupalcode.org/project/demo.git
```

**2. Build your site.** The first time downloads a lot, so don't leave it for the venue Wi-Fi.

```sh
cd demo
hackathons/setup.sh tool-api ../my-site
cd ../my-site
```

Setup ends by printing the site's address and login. Keep this site on your own computer: its passwords are public.

**3. Run a tool by hand.** Log in, go to `/admin/config/development/tool-explorer`, and run **Flag for review** with the title `Old pricing page` and any reason. Then open `/old-pricing-page`: there's a notice at the top.

**4. Connect your agent.**

```sh
bash recipes/tool_api/connect-agent.sh agent
```

Open the `my-site` folder in Claude Code, and allow the `drupal` server when it asks. For another agent, copy the server from `.mcp.json` into its MCP settings. Then ask:

> Flag the About us page for review, because our address has changed.

**If `/about-us` has a notice too, you're ready.** New to all this? The [Tool API hackathon page](https://git.drupalcode.org/project/demo/-/blob/2.x/hackathons/tool-api/README.md) explains the same steps slowly, and how the tool is made. You now have three folders:

| Folder | What it is |
| --- | --- |
| `daci-hackathon-kit` | These instructions, the challenges and the team template |
| `demo` | What built your site. You only need it again to reset the site |
| `my-site` | Your Drupal site |

## Pick a challenge

Each page has the problem, the demo to aim for, and sample content to test on.

| Challenge | In one line |
| --- | --- |
| [1. Smart Publishing Gate](challenges/1-smart-publishing-gate/) | Check a page before it's published, and suggest fixes |
| [2. Living Summaries](challenges/2-living-summaries/) | Notice when a summary no longer matches its article |
| [3. Answer-Ready Content](challenges/3-answer-ready-content/) | Score how well a page works for AI answers and search |
| [4. Multilingual Change Radar](challenges/4-multilingual-change-radar/) | Ask for translation work only when it matters |
| [5. Safe AI by Default](challenges/5-safe-ai-by-default/) | Keep personal details away from AI |
| [6. Agentic ChangeSets](challenges/6-agentic-changesets/) | Review, approve and undo an agent's changes as one set. The hardest |
| [Port a module to tools](challenges/port-a-module/) | Give an existing Drupal module its first tools. Good for a first contribution |

**Have your own idea?** [Propose it before the event](https://docs.google.com/forms/d/e/1FAIpQLScdibUnogwm-SUt6eP8zI40NrvHpaNsju1h9ax_0DP2COGVMA/viewform): we can't accept new ideas on the day. Then you only need the team template.

## On the day: start your project

1. **One person makes the team's repository.** Create a new public repository on GitHub, copy everything in [`team-template/`](team-template/) into it, and follow its README to give it your team's name.
2. **Everyone adds it to their own site.** Drupal only runs code that's inside its own folder, so each teammate clones the repository into `my-site/web/modules/custom/`. The template's README has the commands.
3. **Push often.** Your teammates get your changes with `git pull`, then `ddev drush cr`.

## What counts as done

1. **An agent can run your tool.**
2. **Drupal can run the same tool**, through an ECA model.
3. **It installs as a recipe** on a fresh starter site.
4. **You've submitted it by 16:30:** your code and `WRITEUP.md` are pushed, the repository is public, and its link is in the submission form (link coming).

Then show it live in 3 minutes, plus 1 minute of questions. Have a short recording ready as a backup.

## How it's judged

| What judges look at | Weight |
| --- | --- |
| The tool: people and agents can both use it, with clear inputs and outputs and the right permissions | 35% |
| The problem: it's real, and you explain it clearly | 20% |
| Giving back: merge requests, issues, and feedback on the Tool API | 20% |
| The demo works live | 15% |
| Everyone on the team contributed | 10% |

## Rules

- **Start building on the day.** Setting up, reading and planning before it are fine.
- **Use AI as much as you like, but know your code.** You must have tested it and be able to explain it.
- **Check who may use your tool.** Never skip the access check to make something work.
- **No secrets and no real personal data** in your repository or on your site.
- **Look before you build.** If Tool Belt or another module already has the tool, use it.
- **Write down what was hard** about the Tool API. That feedback counts as a contribution.
- **Be kind.** The [Drupal Code of Conduct](https://www.drupal.org/dcoc) applies all day.

## Stuck?

| Problem | Try |
| --- | --- |
| You want a clean site | In the `daci` folder: `bash daci-hackathon-kit/reset-site.sh my-site`. This puts the site's content and settings back, and keeps your code |
| A new tool doesn't show up | `ddev drush cr`, then restart your agent |
| The agent can't see a page | It acts as the `agent` user, who only sees published pages. That's on purpose, but challenges 1 and 5 let it read drafts |
| The agent works around your tool by running commands | An agent on your computer can use Drush to do anything on the site. Tell it to use only the `drupal` server's tools |
| A recipe fails with "Validation errors were found" | `ddev drush cr`, then run it again |
| Setup fails | Read the end of `my-site/.demo-build.log`, then ask for help |

## Licence

Everything here is [GPL-2.0-or-later](LICENSE.txt), the same as Drupal, so you can copy the template into your own project.
