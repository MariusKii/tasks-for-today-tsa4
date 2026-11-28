# Free hosting and submission links

Repository: https://github.com/MariusKii/tasks-for-today-tsa4

Hosted URL: https://tasks-for-today-tsa4-6bqd.onrender.com

## Verified deployment

Deployed and verified on November 28, 2026. Render reports the Docker service as **Live** on the **Free** instance. Neon reports the database project as **Free plan**.

- Public Welcome, Tasks, Profile and About pages loaded over HTTPS.
- Registration, login, logout and guest create-task protection passed.
- A task was created, viewed, completed, edited while Done and archived on the live PostgreSQL database.
- The task and login account survived the automatic redeploy from `47a0a20` to `0d2c67e`.
- Render private deployment logs contain one `Subject: Task completed: Hosted submission verification` entry at 12:32:45 PM Asia/Manila. Saving that task again while Done produced no second matching entry.
- Archiving removed the verification task from the public schedule, leaving eight active sample tasks.
- GitHub Actions passed all 54 feature tests (212 assertions), formatting checks and the production Docker/PostgreSQL smoke test for `0d2c67e`: https://github.com/MariusKii/tasks-for-today-tsa4/actions/runs/46107872303.

The deployment verification account is test-only and has a randomly generated password. Register your own account for demonstrations. The public profile now uses the provided GROUP 2 - DW31 / Technoraws identity, displays N/A for email, and lists all four members with assigned project responsibilities.

Free Render services sleep when idle; the first visit after inactivity may take around a minute. No paid plan or persistent disk was selected. Completion mail uses private logs, so no real inbox delivery is required.

## Selected architecture

Use a Render **Free** Docker web service and a Neon **Free** PostgreSQL database. No paid disk or paid database is declared. Render's free filesystem is temporary, so the deployed app uses PostgreSQL rather than SQLite. Local development continues using SQLite. Free service quotas and idle startup delays apply; check the current provider dashboards before submission. Never choose an upgrade or add a payment method for this setup.

Official references: [Render free services](https://render.com/docs/free), [Neon plans](https://neon.com/pricing), [Render Docker deployment](https://render.com/docs/deploy-php-laravel-docker).

## Account setup required

For maintenance, sign in to https://dashboard.render.com and https://console.neon.tech with the accounts your group controls. Accept any new account terms yourself and remain on Free plans. Do not paste login passwords or database connection strings into chat. After signing in, the agent can continue the dashboard configuration; approve any new GitHub app access yourself if prompted. Scope repository access to this project when possible.

## Database

In Neon, create a Free PostgreSQL project named `tasks-for-today-tsa4`. Select a region near the Render service. Obtain a connection string with `sslmode=require` from **Connect**. Store it directly as Render's secret `DB_URL` environment variable. Do not commit it to Git. This is a new hosted demonstration database, so it does not import the local browser test login or local archived test task.

## Render

For a future recreation of this deployment, once signed in, open:

https://dashboard.render.com/select-repo?type=blueprint

Select the public `MariusKii/tasks-for-today-tsa4` repository. The included `render.yaml` defines one Free Docker web service. Supply `DB_URL` from Neon when prompted and verify that the estimated price is $0 before creating the service. If the provider requests payment, stop and use another free option.

The Blueprint generates `APP_KEY` securely. The startup script adds Laravel's required `base64:` prefix if needed and uses `RENDER_EXTERNAL_URL` as the actual public `APP_URL`. Do not regenerate `APP_KEY` between deployments. A new deployment migrates the database and seeds demo tasks/profile only when their corresponding tables are empty, preserving later edits and archives.

`SESSION_DRIVER=cookie` avoids temporary server session files; encrypted cookies remain usable across restarts when `APP_KEY` is preserved. HTTPS cookies are enabled on Render. No queue worker is needed. Apache serves only `public/`, with URL rewriting enabled. The `/up` route is the health check.

The default `MAIL_MAILER=log` uses Render's private service logs. `LOG_LEVEL=debug` includes the mail transport output while `APP_DEBUG=false` keeps public error pages private. It generates email for assessment verification without external SMTP. Open the active deployment, choose **All logs**, select **Last hour**, and search for `Task completed:` after changing Pending to Done; save Done again and confirm no second message. Keep logs private because password reset links can appear there.

## Deployment acceptance checks

After the host reports a successful deployment:

1. Open its real HTTPS `onrender.com` URL in a signed-out browser and verify Welcome, Tasks, Profile and About.
2. Register a group-controlled test account and verify login/logout.
3. Create a task, edit it, mark it Done and inspect the log email. Save it as Done again and verify no resend.
4. Archive the task; verify it disappears from the public list.
5. Redeploy/restart and confirm tasks and user accounts still exist in Neon.
6. Copy the repository URL and exact hosted URL into your assessment submission. Update this file and README with the verified hosted URL.

GitHub Actions passed application tests (54 tests, 212 assertions) and the production Docker/PostgreSQL smoke test on commit `2dad3ff`. The run is https://github.com/MariusKii/tasks-for-today-tsa4/actions/runs/46107133229.

GitHub Actions includes application tests and a production Docker/PostgreSQL smoke test. The latter builds the same Dockerfile and verifies migrations, public pages and authentication forms. It uses disposable CI-only database credentials and a deliberately public test encryption key, never production secrets.

## Optional real completion emails with Brevo Free

The source supports Brevo's HTTPS email API through Symfony's official transport while retaining Laravel's Mail facade and TaskCompleted Mailable. Delivery remains in log mode until an administrator deliberately configures a verified sender and API key. No real recipient addresses or credentials are stored in the repository.

1. Create or sign in to a Brevo Free account and complete its account verification. Add and verify the sender address under Senders. Follow any provider approval or domain-authentication requirements. Free-provider senders such as Gmail may be rewritten by Brevo for authentication; an owned, authenticated domain gives more control over the visible sender.
2. Create an API key in your own Brevo account. Keep it private. Enter it directly into Render's Environment settings as `BREVO_API_KEY`, never into chat, GitHub, screenshots or the public profile.
3. Set the following private runtime environment variables on Render:

```dotenv
MAIL_MAILER=brevo
MAIL_FROM_ADDRESS=your-verified-sender@example.com
MAIL_FROM_NAME="Tasks for Today - GROUP 2 DW31"
BREVO_API_KEY=your-private-brevo-api-key
TASK_COMPLETION_RECIPIENTS="member1@example.com,member2@example.com,member3@example.com,member4@example.com"
```

These are example addresses, not actual recipients. `TASK_COMPLETION_RECIPIENTS` takes precedence over the legacy singular `TASK_COMPLETION_RECIPIENT`. Addresses are trimmed, deduplicated and validated. Each recipient receives a separate message without the other addresses in To/CC/BCC. Do not automatically add all registered users as recipients.

4. The `render.yaml` file deliberately preserves the original safe `MAIL_MAILER=log` default. When switching this live service to Brevo, change that key's Blueprint entry to `sync: false` so subsequent Blueprint syncs preserve the dashboard choice. Do not commit real sender/recipient addresses or keys to the Blueprint.
5. Save the runtime settings and redeploy. Start with only an inbox you control in the recipient list. Mark a newly created Pending task as Done, check Brevo's transactional logs and confirm the message reaches the inbox or Spam folder. Provider acceptance alone does not prove inbox delivery. Add the other approved addresses after the initial test.
6. Save that Done task again and confirm no second completion email. The success message explicitly identifies log mode versus a message accepted by an email delivery service. A mail error leaves the task saved and displays a warning.

Brevo currently advertises 300 free email sends per day. Four separate recipients consume four sends per completion, so this allows at most 75 such four-recipient completion events daily if no other messages use the quota. Stay on Free; do not enable paid upgrades. Verification, provider limits and recipient filtering can affect delivery.

Sending remains synchronous and best effort. If a provider failure occurs after earlier recipients were accepted, those earlier emails are not rolled back. Repeating a Pending-to-Done transition intentionally sends to the whole configured list again and can repeat earlier deliveries. There is no durable queue, delivery guarantee or automatic retry in this assessment app.

Ordinary SMTP on ports 25, 465 and 587 is blocked on Render Free. Use the Brevo API transport, not its SMTP transport, for this setup. To return to safe log mode, set `MAIL_MAILER=log` and redeploy; the same completion behavior remains testable without real inbox delivery.

References: [Laravel additional Symfony mail transports](https://laravel.com/docs/13.x/mail#additional-symfony-transports), [Brevo Free limits](https://help.brevo.com/hc/en-us/articles/208580669-FAQs-What-are-the-limits-of-the-Free-plan), [Render SMTP rules](https://render.com/articles/can-i-send-email-over-smtp-from-render).
