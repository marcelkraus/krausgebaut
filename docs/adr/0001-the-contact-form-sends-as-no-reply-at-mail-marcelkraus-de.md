# The contact form sends as no-reply@mail.marcelkraus.de

The site runs on the Uberspace account `krswrk`, where `krausgebaut.de` is a mail domain and `mail@krausgebaut.de` receives every inquiry. Yet the form sends as `no-reply@mail.marcelkraus.de`: the server's `.env.local` sets it as `CONTACT_FROM` and as the `-f` of the DSN, and both name the same address, so envelope and `From:` header agree. `CONTACT_TO` stays `mail@krausgebaut.de`, and `Reply-To` carries the visitor.

Uberspace 8 refuses a sender the account does not own with `553 5.7.1 Sender address rejected`. Its outgoing filter goes further: once the `Reply-To` lies on a third domain—which every genuine inquiry does—it refuses some senders with `554 5.7.1 Spam message rejected`. The form then shows its polite failure and the inquiry is lost. A test mail without a third-domain `Reply-To` passes and proves nothing. Measured with a `Reply-To` on a third domain:

| # | Sender | Result |
| --- | --- | --- |
| 1 | `no-reply@krausgebaut.de`, as an alias of `mail@` and as an address with a forward | refused |
| 2 | `formular@krausgebaut.de` | refused |
| 3 | `mail@krausgebaut.de`, the recipient itself | accepted |
| 4 | `no-reply@mail.marcelkraus.de` | accepted |

Why the filter decides so is not visible from the account. `mail.marcelkraus.de` belongs to the account and carries the two `_domainkey` CNAMEs, so Uberspace signs with DKIM; it is a sending domain and nothing else. Learning why the filter refuses the site's own sender reopens this decision.

The mail leaves through the local MTA; the SPF record includes `spf.uberspace.de`, so the site holds no SMTP credentials. The DSN has three traps:

1. Plain `sendmail://default` calls `sendmail -bs`, and `sendmail` on the host is msmtp, which takes no session, so the command is forced into pipe mode with `-t -i`.
2. The command is URL-encoded; with literal spaces the query string is mangled and the mailer fails with `Unsupported sendmail command flags`.
3. The command carries its own `-f`; without one Symfony appends `-f<From:>`, and the submission server takes only senders whose domain belongs to the account.

```
MAILER_DSN="sendmail://default?command=%2Fusr%2Fsbin%2Fsendmail%20-t%20-i%20-fno-reply%40mail.marcelkraus.de"
```
