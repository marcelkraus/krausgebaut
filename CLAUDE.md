# krausgebaut

The sales website of krausgebaut, Marcel Kraus's internet and IT services, at https://www.krausgebaut.de: services, references and a contact path for acquiring clients. German only, light only.

@CODING_STANDARDS.md

Local development runs under ddev: PHP, Composer and npm run through `ddev exec`, and a file changed on the host reaches the container with a delay that `ddev mutagen sync` waits out.

A push to `main` runs the quality gates and, once they pass, rolls the site out; a pull request runs the gates alone.

An idea not yet picked up lies in `.scratch/idea-workshop.md`.

## Agent skills

### Issue tracker

Issues and specs live as local markdown files under `.scratch/`; none of them go to GitHub. See `docs/agents/issue-tracker.md`.

### Triage labels

The five canonical roles, each label equal to its name. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: one `GLOSSARY.md` and `docs/adr/` at the repository root. See `docs/agents/domain.md`.
