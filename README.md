# Google integration in Nextcloud

🇬 Google integration allows you to automatically migrate your Google calendars, contacts, photos and files into Nextcloud.
This integration supports both personal Google accounts and Google Workspace (formerly G Suite) accounts.

Note that this is a one-time import and will not keep Nextcloud in sync with Google.

## 🚀 Installation

In your Nextcloud, simply enable the Google Integration app through the Apps management.
The Google Integration app is available for Nextcloud >= 22.

## 🔧 Setup

The app needs some setup in the Google API Console in order to work.
To do this, go to Nextcloud Settings > Administration > Connected accounts and follow the instructions in the "Google integration" section.

## **🛠️ State of maintenance**

While there are many things that could be done to further improve this app, the app is currently maintained with **limited effort**. This means:

- The main functionality works for the majority of the use cases
- We will ensure that the app will continue to work like this for future releases and we will fix bugs that we classify as 'critical'
- We will not invest further development resources ourselves in advancing the app with new features
- We do review and enthusiastically welcome community PR's

We would be more than excited if you would like to collaborate with us. We will merge pull requests for new features and fixes. We also would love to welcome co-maintainers.

If there is a strong business case for any development of this app, we will consider your wishes for our roadmap. Please [contact your account manager](https://nextcloud.com/enterprise/) to talk about the possibilities.

## Limitations

- Google Photos import is selection-based and does not import an entire library automatically. It is limited to 2000 items per import session, and users must manually select which photos and videos to import.
- Google does not provide location data for imported photos and imported videos may be lower quality than the original files provided in Google Photos.

## Audit log

When the `admin_audit` app is enabled, these actions are written to the audit log. Tokens and client secrets are never logged, only the names of changed settings.

| Operation | Logged when |
|---|---|
| `integration_google.account.connected` | A user connects their Google account |
| `integration_google.account.disconnected` | A user disconnects their Google account |
| `integration_google.admin_config.updated` | An admin changes the Google integration settings |
| `integration_google.drive_import.started` | A user starts a Google Drive import |
| `integration_google.photos_import.started` | A user starts a Google Photos import |
| `integration_google.calendar.imported` | A user imports a Google calendar |
| `integration_google.contacts.imported` | A user imports their Google contacts |
