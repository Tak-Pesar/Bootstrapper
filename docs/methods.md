[Overview](README.md) / Methods

# Methods

877 methods that can be invoked , grouped by namespace

[global](#global) 11 , [account](#account) 128 , [aicompose](#aicompose) 7 , [auth](#auth) 30 , [bots](#bots) 40 , [channels](#channels) 58 , [chatlists](#chatlists) 11 , [communities](#communities) 9 , [contacts](#contacts) 30 , [ephemeral](#ephemeral) 8 , [folders](#folders) 1 , [fragment](#fragment) 1 , [help](#help) 25 , [langpack](#langpack) 5 , [messages](#messages) 269 , [mtproto](#mtproto) 10 , [payments](#payments) 76 , [phone](#phone) 43 , [photos](#photos) 5 , [premium](#premium) 5 , [smsjobs](#smsjobs) 7 , [stats](#stats) 8 , [stickers](#stickers) 11 , [stories](#stories) 33 , [toncenter](#toncenter) 2 , [updates](#updates) 3 , [upload](#upload) 8 , [users](#users) 7 , [wallet](#wallet) 26

## global

| Method | Description |
| --- | --- |
| [`initConnection`](method/initConnection/README.md) | Initialize connection |
| [`invokeAfterMsg`](method/invokeAfterMsg/README.md) | Invokes a query after successful completion of one of the previous queries |
| [`invokeAfterMsgs`](method/invokeAfterMsgs/README.md) | Invokes a query after a successful completion of previous queries |
| [`invokeWithApnsSecret`](method/invokeWithApnsSecret/README.md) | Official clients only, invoke with Apple push verification |
| [`invokeWithBusinessConnection`](method/invokeWithBusinessConnection/README.md) | Invoke a method using a Telegram Business Bot connection, see here for more info, including a list of the methods that can be wrapped in this constru… |
| [`invokeWithGooglePlayIntegrity`](method/invokeWithGooglePlayIntegrity/README.md) | Official clients only, invoke with Google Play Integrity token |
| [`invokeWithLayer`](method/invokeWithLayer/README.md) | Invoke the specified query using the specified API layer |
| [`invokeWithMessagesRange`](method/invokeWithMessagesRange/README.md) | Invoke with the given message range |
| [`invokeWithoutUpdates`](method/invokeWithoutUpdates/README.md) | Invoke a request without subscribing the used connection for updates (this is enabled by default for file queries) |
| [`invokeWithReCaptcha`](method/invokeWithReCaptcha/README.md) | Official clients only: re-execute a method call that required reCAPTCHA verification via a RECAPTCHA\_CHECK\_%s\_\_%s, where the first placeholder is the… |
| [`invokeWithTakeout`](method/invokeWithTakeout/README.md) | Invoke a method within a takeout session, see here for more info |

## account

| Method | Description |
| --- | --- |
| [`account.acceptAuthorization`](method/account.acceptAuthorization/README.md) | Sends a Telegram Passport authorization form, effectively sharing data with the service |
| [`account.cancelPasswordEmail`](method/account.cancelPasswordEmail/README.md) | Cancel the code that was sent to verify an email to use as 2FA recovery method |
| [`account.changeAuthorizationSettings`](method/account.changeAuthorizationSettings/README.md) | Change settings related to a session |
| [`account.changePhone`](method/account.changePhone/README.md) | Change the phone number of the current account |
| [`account.checkUsername`](method/account.checkUsername/README.md) | Validates a username and checks availability |
| [`account.clearRecentEmojiStatuses`](method/account.clearRecentEmojiStatuses/README.md) | Clears list of recently used emoji statuses |
| [`account.confirmBotConnection`](method/account.confirmBotConnection/README.md) |  |
| [`account.confirmPasswordEmail`](method/account.confirmPasswordEmail/README.md) | Verify an email to use as 2FA recovery method |
| [`account.confirmPhone`](method/account.confirmPhone/README.md) | Confirm a phone number to cancel account deletion, for more info click here |
| [`account.createBusinessChatLink`](method/account.createBusinessChatLink/README.md) | Create a business chat deep link |
| [`account.createTheme`](method/account.createTheme/README.md) | Create a theme |
| [`account.declinePasswordReset`](method/account.declinePasswordReset/README.md) | Abort a pending 2FA password reset, see here for more info |
| [`account.deleteAccount`](method/account.deleteAccount/README.md) | Delete the user's account from the telegram servers |
| [`account.deleteAutoSaveExceptions`](method/account.deleteAutoSaveExceptions/README.md) | Clear all peer-specific autosave settings |
| [`account.deleteBusinessChatLink`](method/account.deleteBusinessChatLink/README.md) | Delete a business chat deep link |
| [`account.deletePasskey`](method/account.deletePasskey/README.md) | Delete a passkey associated to the current account, see here for more info |
| [`account.deleteSecureValue`](method/account.deleteSecureValue/README.md) | Delete stored Telegram Passport documents, for more info see the passport docs |
| [`account.deleteWebBrowserSettingsExceptions`](method/account.deleteWebBrowserSettingsExceptions/README.md) |  |
| [`account.disablePeerConnectedBot`](method/account.disablePeerConnectedBot/README.md) | Permanently disconnect a specific chat from all business bots (equivalent to specifying it in recipients.exclude\_users during initial configuration w… |
| [`account.editBusinessChatLink`](method/account.editBusinessChatLink/README.md) | Edit a created business chat deep link |
| [`account.finishTakeoutSession`](method/account.finishTakeoutSession/README.md) | Terminate a takeout session, see here for more info |
| [`account.getAccountTTL`](method/account.getAccountTTL/README.md) | Get days to live of account |
| [`account.getAllSecureValues`](method/account.getAllSecureValues/README.md) | Get all saved Telegram Passport documents, for more info see the passport docs |
| [`account.getAuthorizationForm`](method/account.getAuthorizationForm/README.md) | Returns a Telegram Passport authorization form for sharing data with a service |
| [`account.getAuthorizations`](method/account.getAuthorizations/README.md) | Get logged-in sessions |
| [`account.getAutoDownloadSettings`](method/account.getAutoDownloadSettings/README.md) | Get media autodownload settings |
| [`account.getAutoSaveSettings`](method/account.getAutoSaveSettings/README.md) | Get autosave settings |
| [`account.getBotBusinessConnection`](method/account.getBotBusinessConnection/README.md) |  |
| [`account.getBusinessChatLinks`](method/account.getBusinessChatLinks/README.md) | List all created business chat deep links |
| [`account.getChannelDefaultEmojiStatuses`](method/account.getChannelDefaultEmojiStatuses/README.md) | Get a list of default suggested channel emoji statuses |
| [`account.getChannelRestrictedStatusEmojis`](method/account.getChannelRestrictedStatusEmojis/README.md) | Returns fetch the full list of custom emoji IDs that cannot be used in channel emoji statuses |
| [`account.getChatThemes`](method/account.getChatThemes/README.md) | Get all available chat themes |
| [`account.getCollectibleEmojiStatuses`](method/account.getCollectibleEmojiStatuses/README.md) | Obtain a list of emoji statuses for owned or hosted collectible gifts |
| [`account.getConnectedBots`](method/account.getConnectedBots/README.md) | List all currently connected business bots |
| [`account.getContactSignUpNotification`](method/account.getContactSignUpNotification/README.md) | Whether the user will receive notifications when contacts sign up |
| [`account.getContentSettings`](method/account.getContentSettings/README.md) | Get sensitive content settings |
| [`account.getDefaultBackgroundEmojis`](method/account.getDefaultBackgroundEmojis/README.md) | Get a set of suggested custom emoji stickers that can be used in an accent color pattern |
| [`account.getDefaultEmojiStatuses`](method/account.getDefaultEmojiStatuses/README.md) | Get a list of default suggested emoji statuses |
| [`account.getDefaultGroupPhotoEmojis`](method/account.getDefaultGroupPhotoEmojis/README.md) | Get a set of suggested custom emoji stickers that can be used as group picture |
| [`account.getDefaultProfilePhotoEmojis`](method/account.getDefaultProfilePhotoEmojis/README.md) | Get a set of suggested custom emoji stickers that can be used as profile picture |
| [`account.getGlobalPrivacySettings`](method/account.getGlobalPrivacySettings/README.md) | Get global privacy settings |
| [`account.getMultiWallPapers`](method/account.getMultiWallPapers/README.md) | Get info about multiple wallpapers |
| [`account.getNotifyExceptions`](method/account.getNotifyExceptions/README.md) | Returns list of chats with non-default notification settings |
| [`account.getNotifySettings`](method/account.getNotifySettings/README.md) | Gets current notification settings for a given user/group, from all users/all groups |
| [`account.getPaidMessagesRevenue`](method/account.getPaidMessagesRevenue/README.md) | Get the number of stars we have received from the specified user thanks to paid messages ; the received amount will be equal to the sent amount multi… |
| [`account.getPasskeys`](method/account.getPasskeys/README.md) | List the passkeys associated to the current account that can be used to log in, see here for more info on passkeys |
| [`account.getPassword`](method/account.getPassword/README.md) | Obtain configuration for two-factor authorization with password |
| [`account.getPasswordSettings`](method/account.getPasswordSettings/README.md) | Get private info associated to the password info (recovery email, telegram passport info &amp; so on) |
| [`account.getPrivacy`](method/account.getPrivacy/README.md) | Get privacy settings of current account |
| [`account.getReactionsNotifySettings`](method/account.getReactionsNotifySettings/README.md) | Get the current reaction notification settings |
| [`account.getRecentEmojiStatuses`](method/account.getRecentEmojiStatuses/README.md) | Get recently used emoji statuses |
| [`account.getSavedMusicIds`](method/account.getSavedMusicIds/README.md) | Fetch the full list of only the IDs of songs currently added to the profile, see here for more info |
| [`account.getSavedRingtones`](method/account.getSavedRingtones/README.md) | Fetch saved notification sounds |
| [`account.getSecureValue`](method/account.getSecureValue/README.md) | Get saved Telegram Passport document, for more info see the passport docs |
| [`account.getTheme`](method/account.getTheme/README.md) | Get theme information |
| [`account.getThemes`](method/account.getThemes/README.md) | Get installed themes |
| [`account.getTmpPassword`](method/account.getTmpPassword/README.md) | Get temporary payment password |
| [`account.getUniqueGiftChatThemes`](method/account.getUniqueGiftChatThemes/README.md) | Obtain all chat themes associated to owned or hosted collectible gifts |
| [`account.getWallPaper`](method/account.getWallPaper/README.md) | Get info about a certain wallpaper |
| [`account.getWallPapers`](method/account.getWallPapers/README.md) | Returns a list of available wallpapers |
| [`account.getWebAuthorizations`](method/account.getWebAuthorizations/README.md) | Get web login widget authorizations |
| [`account.getWebBrowserSettings`](method/account.getWebBrowserSettings/README.md) |  |
| [`account.initPasskeyRegistration`](method/account.initPasskeyRegistration/README.md) | Initialize passkey registration for the current account, see here for more info on the full flow |
| [`account.initTakeoutSession`](method/account.initTakeoutSession/README.md) | Initialize a takeout session, see here for more info |
| [`account.installTheme`](method/account.installTheme/README.md) | Install a theme |
| [`account.installWallPaper`](method/account.installWallPaper/README.md) | Install wallpaper |
| [`account.invalidateSignInCodes`](method/account.invalidateSignInCodes/README.md) | Invalidate the specified login codes, see here for more info |
| [`account.registerDevice`](method/account.registerDevice/README.md) | Register device to receive PUSH notifications |
| [`account.registerPasskey`](method/account.registerPasskey/README.md) | Complete passkey registration for the current account, see here for more info on the full flow |
| [`account.reorderUsernames`](method/account.reorderUsernames/README.md) | Reorder usernames associated with the currently logged-in user |
| [`account.reportPeer`](method/account.reportPeer/README.md) | Report a peer for violation of telegram's Terms of Service |
| [`account.reportProfilePhoto`](method/account.reportProfilePhoto/README.md) | Report a profile photo of a dialog |
| [`account.resendPasswordEmail`](method/account.resendPasswordEmail/README.md) | Resend the code to verify an email to use as 2FA recovery method |
| [`account.resetAuthorization`](method/account.resetAuthorization/README.md) | Log out an active authorized session by its hash |
| [`account.resetNotifySettings`](method/account.resetNotifySettings/README.md) | Resets all notification settings from users and groups |
| [`account.resetPassword`](method/account.resetPassword/README.md) | Initiate a 2FA password reset: can only be used if the user is already logged-in, see here for more info |
| [`account.resetWallPapers`](method/account.resetWallPapers/README.md) | Delete all installed wallpapers, reverting to the default wallpaper set |
| [`account.resetWebAuthorization`](method/account.resetWebAuthorization/README.md) | Log out an active web telegram login session |
| [`account.resetWebAuthorizations`](method/account.resetWebAuthorizations/README.md) | Reset all active web telegram login sessions |
| [`account.resolveBusinessChatLink`](method/account.resolveBusinessChatLink/README.md) | Resolve a business chat deep link |
| [`account.saveAutoDownloadSettings`](method/account.saveAutoDownloadSettings/README.md) | Change media autodownload settings |
| [`account.saveAutoSaveSettings`](method/account.saveAutoSaveSettings/README.md) | Modify autosave settings |
| [`account.saveMusic`](method/account.saveMusic/README.md) | Adds or removes a song from the current user's profile see here for more info on the music tab of the profile page |
| [`account.saveRingtone`](method/account.saveRingtone/README.md) | Save or remove saved notification sound |
| [`account.saveSecureValue`](method/account.saveSecureValue/README.md) | Securely save Telegram Passport document, for more info see the passport docs |
| [`account.saveTheme`](method/account.saveTheme/README.md) | Save a theme |
| [`account.saveWallPaper`](method/account.saveWallPaper/README.md) | Install/uninstall wallpaper |
| [`account.sendChangePhoneCode`](method/account.sendChangePhoneCode/README.md) | Verify a new phone number to associate to the current account |
| [`account.sendConfirmPhoneCode`](method/account.sendConfirmPhoneCode/README.md) | Send confirmation code to cancel account deletion, for more info click here |
| [`account.sendVerifyEmailCode`](method/account.sendVerifyEmailCode/README.md) | Send an email verification code |
| [`account.sendVerifyPhoneCode`](method/account.sendVerifyPhoneCode/README.md) | Send the verification phone code for telegram passport |
| [`account.setAccountTTL`](method/account.setAccountTTL/README.md) | Set account self-destruction period |
| [`account.setAuthorizationTTL`](method/account.setAuthorizationTTL/README.md) | Set time-to-live of current session |
| [`account.setContactSignUpNotification`](method/account.setContactSignUpNotification/README.md) | Toggle contact sign up notifications |
| [`account.setContentSettings`](method/account.setContentSettings/README.md) | Set sensitive content settings (for viewing or hiding NSFW content) |
| [`account.setGlobalPrivacySettings`](method/account.setGlobalPrivacySettings/README.md) | Set global privacy settings |
| [`account.setMainProfileTab`](method/account.setMainProfileTab/README.md) | Changes the main profile tab of the current user, see here for more info |
| [`account.setPrivacy`](method/account.setPrivacy/README.md) | Change privacy settings of current account |
| [`account.setReactionsNotifySettings`](method/account.setReactionsNotifySettings/README.md) | Change the reaction notification settings |
| [`account.toggleConnectedBotPaused`](method/account.toggleConnectedBotPaused/README.md) | Pause or unpause a specific chat, temporarily disconnecting it from all business bots |
| [`account.toggleNoPaidMessagesException`](method/account.toggleNoPaidMessagesException/README.md) | Allow a user to send us messages without paying if paid messages are enabled |
| [`account.toggleSponsoredMessages`](method/account.toggleSponsoredMessages/README.md) | Disable or re-enable Telegram ads for the current Premium account |
| [`account.toggleUsername`](method/account.toggleUsername/README.md) | Activate or deactivate a purchased fragment.com username associated to the currently logged-in user |
| [`account.toggleWebBrowserSettingsException`](method/account.toggleWebBrowserSettingsException/README.md) |  |
| [`account.unregisterDevice`](method/account.unregisterDevice/README.md) | Deletes a device by its token, stops sending PUSH-notifications to it |
| [`account.updateBirthday`](method/account.updateBirthday/README.md) | Update our birthday, see here for more info |
| [`account.updateBusinessAwayMessage`](method/account.updateBusinessAwayMessage/README.md) | Set a list of Telegram Business away messages |
| [`account.updateBusinessGreetingMessage`](method/account.updateBusinessGreetingMessage/README.md) | Set a list of Telegram Business greeting messages |
| [`account.updateBusinessIntro`](method/account.updateBusinessIntro/README.md) | Set or remove the Telegram Business introduction |
| [`account.updateBusinessLocation`](method/account.updateBusinessLocation/README.md) | Businesses may advertise their location using this method, see here for more info |
| [`account.updateBusinessWorkHours`](method/account.updateBusinessWorkHours/README.md) |  |
| [`account.updateColor`](method/account.updateColor/README.md) | Update the accent color and background custom emoji of the current account |
| [`account.updateConnectedBot`](method/account.updateConnectedBot/README.md) | Connect a business bot to the current account, or to change the current connection settings |
| [`account.updateDeviceLocked`](method/account.updateDeviceLocked/README.md) | When client-side passcode lock feature is enabled, will not show message texts in incoming PUSH notifications |
| [`account.updateEmojiStatus`](method/account.updateEmojiStatus/README.md) | Set an emoji status |
| [`account.updateNotifySettings`](method/account.updateNotifySettings/README.md) | Edits notification settings from a given user/group, from all users/all groups |
| [`account.updatePasswordSettings`](method/account.updatePasswordSettings/README.md) | Set a new 2FA password |
| [`account.updatePersonalChannel`](method/account.updatePersonalChannel/README.md) | Associate (or remove) a personal channel , that will be listed on our personal profile page |
| [`account.updateProfile`](method/account.updateProfile/README.md) | Updates user profile |
| [`account.updateStatus`](method/account.updateStatus/README.md) | Updates online user status |
| [`account.updateTheme`](method/account.updateTheme/README.md) | Update theme |
| [`account.updateUsername`](method/account.updateUsername/README.md) | Changes username for the current user |
| [`account.updateWebBrowserSettings`](method/account.updateWebBrowserSettings/README.md) |  |
| [`account.uploadRingtone`](method/account.uploadRingtone/README.md) | Upload notification sound, use account.saveRingtone to convert it and add it to the list of saved notification sounds |
| [`account.uploadTheme`](method/account.uploadTheme/README.md) | Upload theme |
| [`account.uploadWallPaper`](method/account.uploadWallPaper/README.md) | Create and upload a new wallpaper |
| [`account.verifyEmail`](method/account.verifyEmail/README.md) | Verify an email address |
| [`account.verifyPhone`](method/account.verifyPhone/README.md) | Verify a phone number for telegram passport |

## aicompose

| Method | Description |
| --- | --- |
| [`aicompose.createTone`](method/aicompose.createTone/README.md) | Create a new custom AI composer tone |
| [`aicompose.deleteTone`](method/aicompose.deleteTone/README.md) | Permanently delete a custom AI composer tone created by the current user |
| [`aicompose.getTone`](method/aicompose.getTone/README.md) | Fetch information about a single AI composer tone , for example to resolve a shared tone deep link |
| [`aicompose.getToneExample`](method/aicompose.getToneExample/README.md) | Fetch an example showing how an AI composer tone rephrases a sample message, used as a preview in the tone picker |
| [`aicompose.getTones`](method/aicompose.getTones/README.md) | Fetch the list of saved AI composer tones of the current user |
| [`aicompose.saveTone`](method/aicompose.saveTone/README.md) | Install or uninstall an AI composer tone , adding it to or removing it from the list of saved tones of the current user |
| [`aicompose.updateTone`](method/aicompose.updateTone/README.md) | Edit a custom AI composer tone previously created by the current user. Only the fields whose flag is set will be modified |

## auth

| Method | Description |
| --- | --- |
| [`auth.acceptLoginToken`](method/auth.acceptLoginToken/README.md) | Accept QR code login token, logging in the app that generated it |
| [`auth.bindTempAuthKey`](method/auth.bindTempAuthKey/README.md) | Binds a temporary authorization key temp\_auth\_key\_id to the permanent authorization key perm\_auth\_key\_id |
| [`auth.cancelCode`](method/auth.cancelCode/README.md) | Cancel the login verification code |
| [`auth.cancelWebTokenAuthorization`](method/auth.cancelWebTokenAuthorization/README.md) |  |
| [`auth.checkPaidAuth`](method/auth.checkPaidAuth/README.md) | Checks the status of a login payment |
| [`auth.checkPassword`](method/auth.checkPassword/README.md) | Try logging to an account protected by a 2FA password |
| [`auth.checkRecoveryPassword`](method/auth.checkRecoveryPassword/README.md) | Check if the 2FA recovery code sent using auth.requestPasswordRecovery is valid, before passing it to auth.recoverPassword |
| [`auth.dropTempAuthKeys`](method/auth.dropTempAuthKeys/README.md) | Delete all temporary authorization keys except for the ones specified |
| [`auth.exportAuthorization`](method/auth.exportAuthorization/README.md) | Returns data for copying authorization to another data-center |
| [`auth.exportLoginToken`](method/auth.exportLoginToken/README.md) |  |
| [`auth.finishFirebasePnvLogin`](method/auth.finishFirebasePnvLogin/README.md) |  |
| [`auth.finishPasskeyLogin`](method/auth.finishPasskeyLogin/README.md) | Complete login with a passkey over an unauthenticated connection, see here for more info |
| [`auth.firebasePnvSignUp`](method/auth.firebasePnvSignUp/README.md) |  |
| [`auth.importAuthorization`](method/auth.importAuthorization/README.md) | Logs in a user using a key transmitted from his native data-center |
| [`auth.importBotAuthorization`](method/auth.importBotAuthorization/README.md) | Login as a bot |
| [`auth.importLoginToken`](method/auth.importLoginToken/README.md) | Login using a redirected login token, generated in case of DC mismatch during QR code login |
| [`auth.importWebTokenAuthorization`](method/auth.importWebTokenAuthorization/README.md) | Login by importing an authorization token |
| [`auth.initFirebasePnvLogin`](method/auth.initFirebasePnvLogin/README.md) |  |
| [`auth.initPasskeyLogin`](method/auth.initPasskeyLogin/README.md) | Initialize login with a passkey over an unauthenticated connection, see here for more info |
| [`auth.logOut`](method/auth.logOut/README.md) | Logs out the user |
| [`auth.recoverPassword`](method/auth.recoverPassword/README.md) | Reset the 2FA password using the recovery code sent using auth.requestPasswordRecovery |
| [`auth.reportMissingCode`](method/auth.reportMissingCode/README.md) | Official apps only, reports that the SMS authentication code wasn't delivered |
| [`auth.requestFirebaseSms`](method/auth.requestFirebaseSms/README.md) | Request an SMS code via Firebase |
| [`auth.requestPasswordRecovery`](method/auth.requestPasswordRecovery/README.md) | Request recovery code of a 2FA password, only for accounts with a recovery email configured |
| [`auth.resendCode`](method/auth.resendCode/README.md) | Resend the login code via another medium, the phone code type is determined by the return value of the previous auth.sendCode/auth.resendCode: see lo… |
| [`auth.resetAuthorizations`](method/auth.resetAuthorizations/README.md) | Terminates all user's authorized sessions except for the current one |
| [`auth.resetLoginEmail`](method/auth.resetLoginEmail/README.md) | Reset the login email |
| [`auth.sendCode`](method/auth.sendCode/README.md) | Send the verification code for login |
| [`auth.signIn`](method/auth.signIn/README.md) | Signs in a user with a validated phone number |
| [`auth.signUp`](method/auth.signUp/README.md) | Registers a validated phone number in the system |

## bots

| Method | Description |
| --- | --- |
| [`bots.addPreviewMedia`](method/bots.addPreviewMedia/README.md) | Add a main mini app preview, see here for more info |
| [`bots.addUsername`](method/bots.addUsername/README.md) |  |
| [`bots.allowSendMessage`](method/bots.allowSendMessage/README.md) | Allow the specified bot to send us messages |
| [`bots.answerWebhookJSONQuery`](method/bots.answerWebhookJSONQuery/README.md) | Answers a custom query; for bots only |
| [`bots.canSendMessage`](method/bots.canSendMessage/README.md) | Check whether the specified bot can send us messages |
| [`bots.checkDownloadFileParams`](method/bots.checkDownloadFileParams/README.md) | Check if a mini app can request the download of a specific file: called when handling web\_app\_request\_file\_download events |
| [`bots.checkUsername`](method/bots.checkUsername/README.md) | Check whether a username is available and valid for use when creating a managed bot |
| [`bots.createBot`](method/bots.createBot/README.md) | Create a managed bot owned by the current user and controlled by the specified manager bot |
| [`bots.deletePreviewMedia`](method/bots.deletePreviewMedia/README.md) | Delete a main mini app preview, see here for more info |
| [`bots.editAccessSettings`](method/bots.editAccessSettings/README.md) | Edit the access restriction settings of a managed bot; can only be called by the manager bot |
| [`bots.editPreviewMedia`](method/bots.editPreviewMedia/README.md) | Edit a main mini app preview, see here for more info |
| [`bots.exportBotToken`](method/bots.exportBotToken/README.md) | Export the bot token of a managed bot ; can only be called by the manager bot |
| [`bots.getAccessSettings`](method/bots.getAccessSettings/README.md) | Get the access restriction settings of a managed bot; can only be called by the manager bot |
| [`bots.getAdminedBots`](method/bots.getAdminedBots/README.md) | Get a list of bots owned by the current user |
| [`bots.getBotCommands`](method/bots.getBotCommands/README.md) | Obtain a list of bot commands for the specified bot scope and language code |
| [`bots.getBotInfo`](method/bots.getBotInfo/README.md) | Get localized name, about text and description of a bot (or of the current account, if called by a bot) |
| [`bots.getBotMenuButton`](method/bots.getBotMenuButton/README.md) | Gets the menu button action for a given user or for all users, previously set using bots.setBotMenuButton; users can see this information in the botI… |
| [`bots.getBotRecommendations`](method/bots.getBotRecommendations/README.md) | Obtain a list of similarly themed bots, selected based on similarities in their subscriber bases, see here for more info |
| [`bots.getPopularAppBots`](method/bots.getPopularAppBots/README.md) | Fetch popular Main Mini Apps, to be used in the apps tab of global search |
| [`bots.getPreviewInfo`](method/bots.getPreviewInfo/README.md) | Bot owners only, fetch main mini app preview information, see here for more info |
| [`bots.getPreviewMedias`](method/bots.getPreviewMedias/README.md) | Fetch main mini app previews, see here for more info |
| [`bots.getRequestedWebViewButton`](method/bots.getRequestedWebViewButton/README.md) | Fetch the peer request button a bot prepared for a Mini App with bots.requestWebViewButton, invoked when the Mini App emits a web\_app\_request\_chat ev… |
| [`bots.invokeWebViewCustomMethod`](method/bots.invokeWebViewCustomMethod/README.md) | Send a custom request from a mini bot app, triggered by a web\_app\_invoke\_custom\_method event |
| [`bots.removeUsername`](method/bots.removeUsername/README.md) |  |
| [`bots.reorderPreviewMedias`](method/bots.reorderPreviewMedias/README.md) | Reorder a main mini app previews, see here for more info |
| [`bots.reorderUsernames`](method/bots.reorderUsernames/README.md) | Reorder usernames associated to a bot we own |
| [`bots.requestWebViewButton`](method/bots.requestWebViewButton/README.md) | Bots may use this method to prepare a peer request button for a Mini App, see here for more info |
| [`bots.resetBotCommands`](method/bots.resetBotCommands/README.md) | Clear bot commands for the specified bot scope and language code |
| [`bots.sendCustomRequest`](method/bots.sendCustomRequest/README.md) | Sends a custom request; for bots only |
| [`bots.setBotBroadcastDefaultAdminRights`](method/bots.setBotBroadcastDefaultAdminRights/README.md) | Set the default suggested admin rights for bots being added as admins to channels, see here for more info on how to handle them |
| [`bots.setBotCommands`](method/bots.setBotCommands/README.md) | Set bot command list |
| [`bots.setBotGroupDefaultAdminRights`](method/bots.setBotGroupDefaultAdminRights/README.md) | Set the default suggested admin rights for bots being added as admins to groups, see here for more info on how to handle them |
| [`bots.setBotInfo`](method/bots.setBotInfo/README.md) | Set localized name, about text and description of a bot (or of the current account, if called by a bot) |
| [`bots.setBotMenuButton`](method/bots.setBotMenuButton/README.md) | Sets the menu button action for a given user or for all users |
| [`bots.setCustomVerification`](method/bots.setCustomVerification/README.md) | Verify a user or chat on behalf of an organization |
| [`bots.setJoinChatResults`](method/bots.setJoinChatResults/README.md) |  |
| [`bots.toggleUserEmojiStatusPermission`](method/bots.toggleUserEmojiStatusPermission/README.md) | Allow or prevent a bot from changing our emoji status |
| [`bots.toggleUsername`](method/bots.toggleUsername/README.md) | Activate or deactivate a purchased fragment.com username associated to a bot we own |
| [`bots.updateStarRefProgram`](method/bots.updateStarRefProgram/README.md) | Create, edit or delete the affiliate program of a bot we own |
| [`bots.updateUserEmojiStatus`](method/bots.updateUserEmojiStatus/README.md) | Change the emoji status of a user (invoked by bots, see here for more info on the full flow) |

## channels

| Method | Description |
| --- | --- |
| [`channels.checkSearchPostsFlood`](method/channels.checkSearchPostsFlood/README.md) | Check if the specified global post search requires payment |
| [`channels.checkUsername`](method/channels.checkUsername/README.md) | Check if a username is free and can be assigned to a channel/supergroup |
| [`channels.convertToGigagroup`](method/channels.convertToGigagroup/README.md) | Convert a supergroup to a gigagroup, when requested by channel suggestions |
| [`channels.createChannel`](method/channels.createChannel/README.md) | Create a supergroup/channel |
| [`channels.deactivateAllUsernames`](method/channels.deactivateAllUsernames/README.md) | Disable all purchased usernames of a supergroup or channel |
| [`channels.deleteChannel`](method/channels.deleteChannel/README.md) | Delete a channel/supergroup |
| [`channels.deleteHistory`](method/channels.deleteHistory/README.md) | Delete the history of a supergroup |
| [`channels.deleteMessages`](method/channels.deleteMessages/README.md) | Delete messages in a channel/supergroup |
| [`channels.deleteParticipantHistory`](method/channels.deleteParticipantHistory/README.md) | Delete all messages sent by a specific participant of a given supergroup |
| [`channels.editAdmin`](method/channels.editAdmin/README.md) | Modify the admin rights of a user in a supergroup/channel |
| [`channels.editBanned`](method/channels.editBanned/README.md) | Ban/unban/kick a user in a supergroup/channel |
| [`channels.editLocation`](method/channels.editLocation/README.md) | Edit location of geogroup, see here for more info on geogroups |
| [`channels.editPhoto`](method/channels.editPhoto/README.md) | Change the photo of a channel/supergroup |
| [`channels.editTitle`](method/channels.editTitle/README.md) | Edit the name of a channel/supergroup |
| [`channels.exportMessageLink`](method/channels.exportMessageLink/README.md) | Get link and embed info of a message in a channel/supergroup |
| [`channels.getAdminedPublicChannels`](method/channels.getAdminedPublicChannels/README.md) | Get channels/supergroups/geogroups we're admin in. Usually called when the user exceeds the limit for owned public channels/supergroups/geogroups, an… |
| [`channels.getAdminLog`](method/channels.getAdminLog/README.md) | Get the admin log of a channel/supergroup |
| [`channels.getChannelRecommendations`](method/channels.getChannelRecommendations/README.md) | Obtain a list of similarly themed public channels, selected based on similarities in their subscriber bases |
| [`channels.getChannels`](method/channels.getChannels/README.md) | Get info about channels/supergroups |
| [`channels.getFullChannel`](method/channels.getFullChannel/README.md) | Get full info about a supergroup, gigagroup or channel |
| [`channels.getGroupsForDiscussion`](method/channels.getGroupsForDiscussion/README.md) | Get all groups that can be used as discussion groups |
| [`channels.getInactiveChannels`](method/channels.getInactiveChannels/README.md) | Get inactive channels and supergroups |
| [`channels.getLeftChannels`](method/channels.getLeftChannels/README.md) | Get a list of channels/supergroups we left, requires a takeout session, see here for more info |
| [`channels.getMessageAuthor`](method/channels.getMessageAuthor/README.md) | Can only be invoked by non-bot admins of a monoforum , obtains the original sender of a message sent by other monoforum admins to the monoforum, on b… |
| [`channels.getMessages`](method/channels.getMessages/README.md) | Get channel/supergroup messages |
| [`channels.getParticipant`](method/channels.getParticipant/README.md) | Get info about a channel/supergroup participant |
| [`channels.getParticipants`](method/channels.getParticipants/README.md) | Get the participants of a supergroup/channel |
| [`channels.getSendAs`](method/channels.getSendAs/README.md) | Obtains a list of peers that can be displayed as the sender in a specific context. With for\_live\_stories, returns peers that may author live story in… |
| [`channels.inviteToChannel`](method/channels.inviteToChannel/README.md) | Invite users to a channel/supergroup |
| [`channels.joinChannel`](method/channels.joinChannel/README.md) | Join a channel/supergroup |
| [`channels.leaveChannel`](method/channels.leaveChannel/README.md) | Leave a channel/supergroup |
| [`channels.readHistory`](method/channels.readHistory/README.md) | Mark channel/supergroup history as read |
| [`channels.readMessageContents`](method/channels.readMessageContents/README.md) | Mark channel/supergroup message contents as read, emitting an updateChannelReadMessagesContents |
| [`channels.reorderUsernames`](method/channels.reorderUsernames/README.md) | Reorder active usernames |
| [`channels.reportAntiSpamFalsePositive`](method/channels.reportAntiSpamFalsePositive/README.md) | Report a native antispam false positive |
| [`channels.reportSpam`](method/channels.reportSpam/README.md) | Reports some messages from a user in a supergroup as spam; requires administrator rights in the supergroup |
| [`channels.restrictSponsoredMessages`](method/channels.restrictSponsoredMessages/README.md) | Disable ads on the specified channel, for all users |
| [`channels.searchPosts`](method/channels.searchPosts/README.md) | Globally search for posts from public channels (including those we aren't a member of) containing either a specific hashtag, or a full text query |
| [`channels.setBoostsToUnblockRestrictions`](method/channels.setBoostsToUnblockRestrictions/README.md) | Admins with ban\_users admin rights may allow users that apply a certain number of booosts to the group to bypass slow mode and other supergroup restr… |
| [`channels.setDiscussionGroup`](method/channels.setDiscussionGroup/README.md) | Associate a group to a channel as discussion group for that channel |
| [`channels.setEmojiStickers`](method/channels.setEmojiStickers/README.md) | Set a custom emoji stickerset for supergroups. Only usable after reaching at least the boost level specified in the group\_emoji\_stickers\_level\_min co… |
| [`channels.setMainProfileTab`](method/channels.setMainProfileTab/README.md) | Changes the main profile tab of a channel, see here for more info |
| [`channels.setStickers`](method/channels.setStickers/README.md) | Associate a stickerset to the supergroup |
| [`channels.toggleAntiSpam`](method/channels.toggleAntiSpam/README.md) | Enable or disable the native antispam system |
| [`channels.toggleAutotranslation`](method/channels.toggleAutotranslation/README.md) | Toggle autotranslation in a channel, for all users: see here for more info |
| [`channels.toggleForum`](method/channels.toggleForum/README.md) | Enable or disable forum functionality in a supergroup |
| [`channels.toggleJoinRequest`](method/channels.toggleJoinRequest/README.md) | Set whether all users should request admin approval to join the group |
| [`channels.toggleJoinToSend`](method/channels.toggleJoinToSend/README.md) | Set whether all users should join a discussion group in order to comment on a post |
| [`channels.toggleParticipantsHidden`](method/channels.toggleParticipantsHidden/README.md) | Hide or display the participants list in a supergroup |
| [`channels.togglePreHistoryHidden`](method/channels.togglePreHistoryHidden/README.md) | Hide/unhide message history for new channel/supergroup users |
| [`channels.toggleSignatures`](method/channels.toggleSignatures/README.md) | Enable/disable message signatures in channels |
| [`channels.toggleSlowMode`](method/channels.toggleSlowMode/README.md) | Toggle supergroup slow mode: if enabled, users will only be able to send one message every seconds seconds |
| [`channels.toggleUsername`](method/channels.toggleUsername/README.md) | Activate or deactivate a purchased fragment.com username associated to a supergroup or channel we own |
| [`channels.toggleViewForumAsMessages`](method/channels.toggleViewForumAsMessages/README.md) | Users may also choose to display messages from all topics of a forum as if they were sent to a normal group, using a "View as messages" setting in th… |
| [`channels.updateColor`](method/channels.updateColor/README.md) | Update the accent color and background custom emoji of a channel |
| [`channels.updateEmojiStatus`](method/channels.updateEmojiStatus/README.md) | Set an emoji status for a channel or supergroup |
| [`channels.updatePaidMessagesPrice`](method/channels.updatePaidMessagesPrice/README.md) | Enable or disable paid messages in this supergroup or monoforum |
| [`channels.updateUsername`](method/channels.updateUsername/README.md) | Change or remove the username of a supergroup/channel |

## chatlists

| Method | Description |
| --- | --- |
| [`chatlists.checkChatlistInvite`](method/chatlists.checkChatlistInvite/README.md) | Obtain information about a chat folder deep link |
| [`chatlists.deleteExportedInvite`](method/chatlists.deleteExportedInvite/README.md) | Delete a previously created chat folder deep link |
| [`chatlists.editExportedInvite`](method/chatlists.editExportedInvite/README.md) | Edit a chat folder deep link |
| [`chatlists.exportChatlistInvite`](method/chatlists.exportChatlistInvite/README.md) | Export a folder , creating a chat folder deep link |
| [`chatlists.getChatlistUpdates`](method/chatlists.getChatlistUpdates/README.md) | Fetch new chats associated with an imported chat folder deep link . Must be invoked at most every chatlist\_update\_period seconds (as per the related… |
| [`chatlists.getExportedInvites`](method/chatlists.getExportedInvites/README.md) | List all chat folder deep links associated to a folder |
| [`chatlists.getLeaveChatlistSuggestions`](method/chatlists.getLeaveChatlistSuggestions/README.md) | Returns identifiers of pinned or always included chats from a chat folder imported using a chat folder deep link , which are suggested to be left whe… |
| [`chatlists.hideChatlistUpdates`](method/chatlists.hideChatlistUpdates/README.md) | Dismiss new pending peers recently added to a chat folder deep link |
| [`chatlists.joinChatlistInvite`](method/chatlists.joinChatlistInvite/README.md) | Import a chat folder deep link , joining some or all the chats in the folder |
| [`chatlists.joinChatlistUpdates`](method/chatlists.joinChatlistUpdates/README.md) | Join channels and supergroups recently added to a chat folder deep link |
| [`chatlists.leaveChatlist`](method/chatlists.leaveChatlist/README.md) | Delete a folder imported using a chat folder deep link |

## communities

| Method | Description |
| --- | --- |
| [`communities.create`](method/communities.create/README.md) |  |
| [`communities.getJoinedCommunities`](method/communities.getJoinedCommunities/README.md) |  |
| [`communities.getParticipantJoinedChats`](method/communities.getParticipantJoinedChats/README.md) |  |
| [`communities.getPeerLinkRequests`](method/communities.getPeerLinkRequests/README.md) |  |
| [`communities.toggleAllPeerLinkRequestApproval`](method/communities.toggleAllPeerLinkRequestApproval/README.md) |  |
| [`communities.toggleCommunityCollapsedInDialogs`](method/communities.toggleCommunityCollapsedInDialogs/README.md) |  |
| [`communities.toggleParticipantBanned`](method/communities.toggleParticipantBanned/README.md) |  |
| [`communities.togglePeerLink`](method/communities.togglePeerLink/README.md) |  |
| [`communities.togglePeerLinkRequestApproval`](method/communities.togglePeerLinkRequestApproval/README.md) |  |

## contacts

| Method | Description |
| --- | --- |
| [`contacts.acceptContact`](method/contacts.acceptContact/README.md) | If the add contact action bar is active, add that user as contact |
| [`contacts.addContact`](method/contacts.addContact/README.md) | Add an existing telegram user as contact |
| [`contacts.block`](method/contacts.block/README.md) | Adds a peer to a blocklist, see here for more info |
| [`contacts.blockFromReplies`](method/contacts.blockFromReplies/README.md) | Stop getting notifications about discussion replies of a certain user in @replies |
| [`contacts.deleteByPhones`](method/contacts.deleteByPhones/README.md) | Delete contacts by phone number |
| [`contacts.deleteContacts`](method/contacts.deleteContacts/README.md) | Deletes several contacts from the list |
| [`contacts.editCloseFriends`](method/contacts.editCloseFriends/README.md) | Edit the close friends list, see here for more info |
| [`contacts.exportContactToken`](method/contacts.exportContactToken/README.md) | Generates a temporary profile link for the currently logged-in user |
| [`contacts.exportNoPaidMessagesToken`](method/contacts.exportNoPaidMessagesToken/README.md) |  |
| [`contacts.getBirthdays`](method/contacts.getBirthdays/README.md) | Fetch all users with birthdays that fall within +1/-1 days, relative to the current day: this method should be invoked by clients every 6-8 hours, an… |
| [`contacts.getBlocked`](method/contacts.getBlocked/README.md) | Returns the list of blocked users |
| [`contacts.getContactIDs`](method/contacts.getContactIDs/README.md) |  |
| [`contacts.getContacts`](method/contacts.getContacts/README.md) | Returns the current user's contact list |
| [`contacts.getLocated`](method/contacts.getLocated/README.md) | Get users and geochats near you, see here for more info |
| [`contacts.getSaved`](method/contacts.getSaved/README.md) | Get all contacts, requires a takeout session, see here for more info |
| [`contacts.getSponsoredPeers`](method/contacts.getSponsoredPeers/README.md) | Obtain a list of sponsored peer search results for a given query |
| [`contacts.getStatuses`](method/contacts.getStatuses/README.md) | Use this method to obtain the online statuses of all contacts with an accessible Telegram account |
| [`contacts.getTopPeers`](method/contacts.getTopPeers/README.md) | Get most used peers |
| [`contacts.importContacts`](method/contacts.importContacts/README.md) | Imports contacts: saves a full list on the server, adds already registered contacts to the contact list, returns added contacts and their info |
| [`contacts.importContactToken`](method/contacts.importContactToken/README.md) | Obtain user info from a temporary profile link |
| [`contacts.importNoPaidMessagesToken`](method/contacts.importNoPaidMessagesToken/README.md) |  |
| [`contacts.resetSaved`](method/contacts.resetSaved/README.md) | Removes all contacts without an associated Telegram account |
| [`contacts.resetTopPeerRating`](method/contacts.resetTopPeerRating/README.md) | Reset rating of top peer |
| [`contacts.resolvePhone`](method/contacts.resolvePhone/README.md) | Resolve a phone number to get user info, if their privacy settings allow it |
| [`contacts.resolveUsername`](method/contacts.resolveUsername/README.md) | Resolve a @username to get peer info |
| [`contacts.search`](method/contacts.search/README.md) | Returns users found by username substring |
| [`contacts.setBlocked`](method/contacts.setBlocked/README.md) | Replace the contents of an entire blocklist, see here for more info |
| [`contacts.toggleTopPeers`](method/contacts.toggleTopPeers/README.md) | Enable/disable top peers |
| [`contacts.unblock`](method/contacts.unblock/README.md) | Deletes a peer from a blocklist, see here for more info |
| [`contacts.updateContactNote`](method/contacts.updateContactNote/README.md) | Update the private note associated to a contact; see here for more info |

## ephemeral

| Method | Description |
| --- | --- |
| [`ephemeral.deleteAllWelcomeMessages`](method/ephemeral.deleteAllWelcomeMessages/README.md) |  |
| [`ephemeral.deleteMessage`](method/ephemeral.deleteMessage/README.md) |  |
| [`ephemeral.deleteWelcomeMessage`](method/ephemeral.deleteWelcomeMessage/README.md) |  |
| [`ephemeral.editMessage`](method/ephemeral.editMessage/README.md) |  |
| [`ephemeral.getCallbackAnswer`](method/ephemeral.getCallbackAnswer/README.md) |  |
| [`ephemeral.getWelcomeMessages`](method/ephemeral.getWelcomeMessages/README.md) |  |
| [`ephemeral.reportMessage`](method/ephemeral.reportMessage/README.md) |  |
| [`ephemeral.sendMessage`](method/ephemeral.sendMessage/README.md) |  |

## folders

| Method | Description |
| --- | --- |
| [`folders.editPeerFolders`](method/folders.editPeerFolders/README.md) | Edit peers in peer folder |

## fragment

| Method | Description |
| --- | --- |
| [`fragment.getCollectibleInfo`](method/fragment.getCollectibleInfo/README.md) | Fetch information about a fragment collectible, see here for more info on the full flow |

## help

| Method | Description |
| --- | --- |
| [`help.acceptTermsOfService`](method/help.acceptTermsOfService/README.md) | Accept the new terms of service |
| [`help.dismissSuggestion`](method/help.dismissSuggestion/README.md) | Dismiss a suggestion, see here for more info |
| [`help.editUserInfo`](method/help.editUserInfo/README.md) | Internal use |
| [`help.getAppConfig`](method/help.getAppConfig/README.md) | Get app-specific configuration, see client configuration for more info on the result |
| [`help.getAppUpdate`](method/help.getAppUpdate/README.md) | Returns information on update availability for the current application |
| [`help.getCdnConfig`](method/help.getCdnConfig/README.md) | Get configuration for CDN file downloads |
| [`help.getConfig`](method/help.getConfig/README.md) | Returns current configuration, including data center configuration |
| [`help.getCountriesList`](method/help.getCountriesList/README.md) | Get name, ISO code, localized name and phone codes/patterns of all available countries |
| [`help.getDeepLinkInfo`](method/help.getDeepLinkInfo/README.md) | Get info about an unsupported deep link, see here for more info |
| [`help.getInviteText`](method/help.getInviteText/README.md) | Returns localized text of a text message with an invitation |
| [`help.getNearestDc`](method/help.getNearestDc/README.md) | Returns info on data center nearest to the user |
| [`help.getPassportConfig`](method/help.getPassportConfig/README.md) | Get passport configuration |
| [`help.getPeerColors`](method/help.getPeerColors/README.md) | Get the set of accent color palettes that can be used for message accents |
| [`help.getPeerProfileColors`](method/help.getPeerProfileColors/README.md) | Get the set of accent color palettes that can be used in profile page backgrounds |
| [`help.getPremiumPromo`](method/help.getPremiumPromo/README.md) | Get Telegram Premium promotion information |
| [`help.getPromoData`](method/help.getPromoData/README.md) | Returns a set of useful suggestions and PSA/MTProxy sponsored peers, see here for more info |
| [`help.getRecentMeUrls`](method/help.getRecentMeUrls/README.md) | Get recently used t.me links |
| [`help.getSupport`](method/help.getSupport/README.md) | Returns the support user for the "ask a question" feature |
| [`help.getSupportName`](method/help.getSupportName/README.md) | Get localized name of the telegram support user |
| [`help.getTermsOfServiceUpdate`](method/help.getTermsOfServiceUpdate/README.md) | Look for updates of telegram's terms of service |
| [`help.getTimezonesList`](method/help.getTimezonesList/README.md) | Returns timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours |
| [`help.getUserInfo`](method/help.getUserInfo/README.md) | Can only be used by TSF members to obtain internal information |
| [`help.hidePromoData`](method/help.hidePromoData/README.md) | Hide MTProxy/Public Service Announcement information |
| [`help.saveAppLog`](method/help.saveAppLog/README.md) | Saves logs of application on the server |
| [`help.setBotUpdatesStatus`](method/help.setBotUpdatesStatus/README.md) | Informs the server about the number of pending bot updates if they haven't been processed for a long time; for bots only |

## langpack

| Method | Description |
| --- | --- |
| [`langpack.getDifference`](method/langpack.getDifference/README.md) | Get new strings in language pack |
| [`langpack.getLangPack`](method/langpack.getLangPack/README.md) | Get localization pack strings |
| [`langpack.getLanguage`](method/langpack.getLanguage/README.md) | Get information about a language in a localization pack |
| [`langpack.getLanguages`](method/langpack.getLanguages/README.md) | Get information about all languages in a localization pack |
| [`langpack.getStrings`](method/langpack.getStrings/README.md) | Get strings from a language pack |

## messages

| Method | Description |
| --- | --- |
| [`messages.acceptEncryption`](method/messages.acceptEncryption/README.md) | Confirms creation of a secret chat |
| [`messages.acceptUrlAuth`](method/messages.acceptUrlAuth/README.md) | Use this to accept a Seamless Telegram Login authorization request, for more info click here |
| [`messages.addChatUser`](method/messages.addChatUser/README.md) | Adds a user to a chat and sends a service message on it |
| [`messages.addPollAnswer`](method/messages.addPollAnswer/README.md) | Add an answer option to an open-answer poll |
| [`messages.appendTodoList`](method/messages.appendTodoList/README.md) | Appends one or more items to a todo list |
| [`messages.checkChatInvite`](method/messages.checkChatInvite/README.md) | Check the validity of a chat invite link and get basic info about it |
| [`messages.checkHistoryImport`](method/messages.checkHistoryImport/README.md) | Obtains information about a chat export file, generated by a foreign chat app, click here for more info about imported chats |
| [`messages.checkHistoryImportPeer`](method/messages.checkHistoryImportPeer/README.md) | Check whether chat history exported from another chat app can be imported into a specific Telegram chat, click here for more info |
| [`messages.checkQuickReplyShortcut`](method/messages.checkQuickReplyShortcut/README.md) | Before offering the user the choice to add a message to a quick reply shortcut, to make sure that none of the limits specified here were reached |
| [`messages.checkUrlAuthMatchCode`](method/messages.checkUrlAuthMatchCode/README.md) | Validate the match code selected by the user against the code shown on the login page, as part of the OAuth authorization flow |
| [`messages.clearAllDrafts`](method/messages.clearAllDrafts/README.md) | Clear all drafts |
| [`messages.clearRecentReactions`](method/messages.clearRecentReactions/README.md) | Clear recently used message reactions |
| [`messages.clearRecentStickers`](method/messages.clearRecentStickers/README.md) | Clear recent stickers |
| [`messages.clickSponsoredMessage`](method/messages.clickSponsoredMessage/README.md) | Informs the server that the user has interacted with a sponsored message in one of the ways listed here |
| [`messages.composeMessageWithAI`](method/messages.composeMessageWithAI/README.md) | Invokes telegram's AI Editor that can translate, transform, fixup and/or emojify your message in a number of different ways, privately powered by Coc… |
| [`messages.composeRichMessageWithAI`](method/messages.composeRichMessageWithAI/README.md) |  |
| [`messages.createChat`](method/messages.createChat/README.md) | Creates a new chat |
| [`messages.createForumTopic`](method/messages.createForumTopic/README.md) | Create a forum topic |
| [`messages.declineUrlAuth`](method/messages.declineUrlAuth/README.md) | Decline an incoming OAuth authorization request , notifying the server that the user refused the login request |
| [`messages.deleteChat`](method/messages.deleteChat/README.md) | Delete a chat |
| [`messages.deleteChatUser`](method/messages.deleteChatUser/README.md) | Deletes a user from a chat and sends a service message on it |
| [`messages.deleteExportedChatInvite`](method/messages.deleteExportedChatInvite/README.md) | Delete a chat invite |
| [`messages.deleteFactCheck`](method/messages.deleteFactCheck/README.md) | Delete a fact-check from a message |
| [`messages.deleteHistory`](method/messages.deleteHistory/README.md) | Deletes communication history |
| [`messages.deleteMessages`](method/messages.deleteMessages/README.md) | Deletes messages by their identifiers |
| [`messages.deleteParticipantReaction`](method/messages.deleteParticipantReaction/README.md) | As an admin, remove all of a specific participant's reactions from a single message |
| [`messages.deleteParticipantReactions`](method/messages.deleteParticipantReactions/README.md) | As an admin, remove all of a specific participant's reactions from every message in a group or channel |
| [`messages.deletePhoneCallHistory`](method/messages.deletePhoneCallHistory/README.md) | Delete the entire phone call history |
| [`messages.deletePollAnswer`](method/messages.deletePollAnswer/README.md) | Remove an answer option from an open-answer poll |
| [`messages.deleteQuickReplyMessages`](method/messages.deleteQuickReplyMessages/README.md) | Delete one or more messages from a quick reply shortcut. This will also emit an updateDeleteQuickReplyMessages update |
| [`messages.deleteQuickReplyShortcut`](method/messages.deleteQuickReplyShortcut/README.md) |  |
| [`messages.deleteRevokedExportedChatInvites`](method/messages.deleteRevokedExportedChatInvites/README.md) | Delete all revoked chat invites |
| [`messages.deleteSavedHistory`](method/messages.deleteSavedHistory/README.md) | Deletes messages from a monoforum topic , or deletes messages forwarded from a specific peer to saved messages |
| [`messages.deleteScheduledMessages`](method/messages.deleteScheduledMessages/README.md) | Delete scheduled messages |
| [`messages.deleteTopicHistory`](method/messages.deleteTopicHistory/README.md) | Delete message history of a forum topic |
| [`messages.discardEncryption`](method/messages.discardEncryption/README.md) | Cancels a request for creation and/or delete info on secret chat |
| [`messages.editChatAbout`](method/messages.editChatAbout/README.md) | Edit the description of a group/supergroup/channel |
| [`messages.editChatAdmin`](method/messages.editChatAdmin/README.md) | Make a user admin in a basic group |
| [`messages.editChatCreator`](method/messages.editChatCreator/README.md) | Transfer the ownership of a basic group, supergroup or channel to another user, see here for the full flow |
| [`messages.editChatDefaultBannedRights`](method/messages.editChatDefaultBannedRights/README.md) | Edit the default banned rights of a channel/supergroup/group |
| [`messages.editChatParticipantRank`](method/messages.editChatParticipantRank/README.md) | Edit a group participant's tag |
| [`messages.editChatPhoto`](method/messages.editChatPhoto/README.md) | Changes chat photo and sends a service message on it |
| [`messages.editChatTitle`](method/messages.editChatTitle/README.md) | Changes chat name and sends a service message on it |
| [`messages.editExportedChatInvite`](method/messages.editExportedChatInvite/README.md) | Edit an exported chat invite |
| [`messages.editFactCheck`](method/messages.editFactCheck/README.md) | Edit/create a fact-check on a message |
| [`messages.editForumTopic`](method/messages.editForumTopic/README.md) | Edit forum topic |
| [`messages.editInlineBotMessage`](method/messages.editInlineBotMessage/README.md) | Edit an inline bot message |
| [`messages.editInlineBotMessageWidgetData`](method/messages.editInlineBotMessageWidgetData/README.md) |  |
| [`messages.editMessage`](method/messages.editMessage/README.md) | Edit message |
| [`messages.editMessageWidgetData`](method/messages.editMessageWidgetData/README.md) |  |
| [`messages.editQuickReplyShortcut`](method/messages.editQuickReplyShortcut/README.md) |  |
| [`messages.editWidgetData`](method/messages.editWidgetData/README.md) |  |
| [`messages.exportChatInvite`](method/messages.exportChatInvite/README.md) | Export an invite link for a chat |
| [`messages.faveSticker`](method/messages.faveSticker/README.md) | Mark or unmark a sticker as favorite |
| [`messages.forwardMessages`](method/messages.forwardMessages/README.md) | Forwards messages by their IDs |
| [`messages.getAdminsWithInvites`](method/messages.getAdminsWithInvites/README.md) | Get info about chat invites generated by admins |
| [`messages.getAllDrafts`](method/messages.getAllDrafts/README.md) |  |
| [`messages.getAllStickers`](method/messages.getAllStickers/README.md) | Get all installed stickers |
| [`messages.getArchivedStickers`](method/messages.getArchivedStickers/README.md) | Get all archived stickers |
| [`messages.getAttachedStickers`](method/messages.getAttachedStickers/README.md) | Get stickers attached to a photo or video |
| [`messages.getAttachMenuBot`](method/messages.getAttachMenuBot/README.md) | Returns attachment menu entry for a bot mini app that can be launched from the attachment menu |
| [`messages.getAttachMenuBots`](method/messages.getAttachMenuBots/README.md) | Returns installed attachment menu bot mini apps |
| [`messages.getAvailableEffects`](method/messages.getAvailableEffects/README.md) | Fetch the full list of usable animated message effects |
| [`messages.getAvailableReactions`](method/messages.getAvailableReactions/README.md) | Obtain available message reactions |
| [`messages.getBotApp`](method/messages.getBotApp/README.md) | Obtain information about a direct link Mini App |
| [`messages.getBotCallbackAnswer`](method/messages.getBotCallbackAnswer/README.md) | Press an inline callback button and get a callback answer from the bot |
| [`messages.getBotWidgetQueryAnswer`](method/messages.getBotWidgetQueryAnswer/README.md) |  |
| [`messages.getChatInviteImporters`](method/messages.getChatInviteImporters/README.md) | Get info about the users that joined the chat using a specific chat invite |
| [`messages.getChats`](method/messages.getChats/README.md) | Returns chat basic info on their IDs |
| [`messages.getCommonChats`](method/messages.getCommonChats/README.md) | Get chats in common with a user |
| [`messages.getCustomEmojiDocuments`](method/messages.getCustomEmojiDocuments/README.md) | Fetch custom emoji stickers |
| [`messages.getDefaultHistoryTTL`](method/messages.getDefaultHistoryTTL/README.md) | Gets the default value of the Time-To-Live setting, applied to all new chats |
| [`messages.getDefaultTagReactions`](method/messages.getDefaultTagReactions/README.md) | Fetch a default recommended list of saved message tag reactions |
| [`messages.getDhConfig`](method/messages.getDhConfig/README.md) | Returns configuration parameters for Diffie-Hellman key generation. Can also return a random sequence of bytes of required length |
| [`messages.getDialogFilters`](method/messages.getDialogFilters/README.md) | Get folders |
| [`messages.getDialogs`](method/messages.getDialogs/README.md) | Returns the current user dialog list |
| [`messages.getDialogUnreadMarks`](method/messages.getDialogUnreadMarks/README.md) | Get dialogs manually marked as unread |
| [`messages.getDiscussionMessage`](method/messages.getDiscussionMessage/README.md) | Get discussion message from the associated discussion group of a channel to show it on top of the comment section, without actually joining the group |
| [`messages.getDocumentByHash`](method/messages.getDocumentByHash/README.md) | Get a document by its SHA256 hash, mainly used for gifs |
| [`messages.getEmojiGameInfo`](method/messages.getEmojiGameInfo/README.md) | Fetch dice game information |
| [`messages.getEmojiGroups`](method/messages.getEmojiGroups/README.md) | Represents a list of emoji categories |
| [`messages.getEmojiKeywords`](method/messages.getEmojiKeywords/README.md) | Get localized emoji keywords |
| [`messages.getEmojiKeywordsDifference`](method/messages.getEmojiKeywordsDifference/README.md) | Get changed emoji keywords |
| [`messages.getEmojiKeywordsLanguages`](method/messages.getEmojiKeywordsLanguages/README.md) | Obtain a list of related languages that must be used when fetching emoji keyword lists |
| [`messages.getEmojiProfilePhotoGroups`](method/messages.getEmojiProfilePhotoGroups/README.md) | Represents a list of emoji categories, to be used when selecting custom emojis to set as profile picture |
| [`messages.getEmojiStatusGroups`](method/messages.getEmojiStatusGroups/README.md) | Represents a list of emoji categories, to be used when selecting custom emojis to set as custom emoji status |
| [`messages.getEmojiStickerGroups`](method/messages.getEmojiStickerGroups/README.md) | Represents a list of emoji categories, to be used when choosing a sticker |
| [`messages.getEmojiStickers`](method/messages.getEmojiStickers/README.md) | Gets the list of currently installed custom emoji stickersets |
| [`messages.getEmojiURL`](method/messages.getEmojiURL/README.md) | Returns an HTTP URL which can be used to automatically log in into translation platform and suggest new emoji keywords . The URL will be valid for 30… |
| [`messages.getExportedChatInvite`](method/messages.getExportedChatInvite/README.md) | Get info about a chat invite |
| [`messages.getExportedChatInvites`](method/messages.getExportedChatInvites/README.md) | Get info about the chat invites of a specific chat |
| [`messages.getExtendedMedia`](method/messages.getExtendedMedia/README.md) | Fetch updated information about paid media, see here for the full flow |
| [`messages.getFactCheck`](method/messages.getFactCheck/README.md) | Fetch one or more factchecks, see here for the full flow |
| [`messages.getFavedStickers`](method/messages.getFavedStickers/README.md) | Get faved stickers |
| [`messages.getFeaturedEmojiStickers`](method/messages.getFeaturedEmojiStickers/README.md) | Gets featured custom emoji stickersets |
| [`messages.getFeaturedStickers`](method/messages.getFeaturedStickers/README.md) | Get featured stickers |
| [`messages.getForumTopics`](method/messages.getForumTopics/README.md) | Get topics of a forum |
| [`messages.getForumTopicsByID`](method/messages.getForumTopicsByID/README.md) | Get forum topics by their ID |
| [`messages.getFullChat`](method/messages.getFullChat/README.md) | Get full info about a basic group |
| [`messages.getFutureChatCreatorAfterLeave`](method/messages.getFutureChatCreatorAfterLeave/README.md) | Group/channel owners only: returns the ID of the user that will become the new owner of the group if we decide to leave the group, see here for more… |
| [`messages.getGameHighScores`](method/messages.getGameHighScores/README.md) | Get highscores of a game |
| [`messages.getHistory`](method/messages.getHistory/README.md) | Returns the message history in a peer |
| [`messages.getInlineBotResults`](method/messages.getInlineBotResults/README.md) | Query an inline bot |
| [`messages.getInlineGameHighScores`](method/messages.getInlineGameHighScores/README.md) | Get highscores of a game sent using an inline bot |
| [`messages.getMaskStickers`](method/messages.getMaskStickers/README.md) | Get installed mask stickers |
| [`messages.getMessageEditData`](method/messages.getMessageEditData/README.md) | Find out if a media message's caption can be edited |
| [`messages.getMessageReactionsList`](method/messages.getMessageReactionsList/README.md) | Get message reaction list, along with the sender of each reaction |
| [`messages.getMessageReadParticipants`](method/messages.getMessageReadParticipants/README.md) | Get which users read a specific message: only available for groups and supergroups with less than chat\_read\_mark\_size\_threshold members, read receipt… |
| [`messages.getMessages`](method/messages.getMessages/README.md) | Returns the list of messages by their IDs |
| [`messages.getMessagesReactions`](method/messages.getMessagesReactions/README.md) | Get message reactions |
| [`messages.getMessagesViews`](method/messages.getMessagesViews/README.md) | Get and increase the view counter of a message sent or forwarded from a channel |
| [`messages.getMyStickers`](method/messages.getMyStickers/README.md) | Fetch all stickersets owned by the current user |
| [`messages.getOldFeaturedStickers`](method/messages.getOldFeaturedStickers/README.md) | Method for fetching previously featured stickers |
| [`messages.getOnlines`](method/messages.getOnlines/README.md) | Get count of online users in a chat |
| [`messages.getOutboxReadDate`](method/messages.getOutboxReadDate/README.md) | Get the exact read date of one of our messages, sent to a private chat with another user |
| [`messages.getPaidReactionPrivacy`](method/messages.getPaidReactionPrivacy/README.md) | Fetches an updatePaidReactionPrivacy update with the current default paid reaction privacy, see here for more info |
| [`messages.getPeerDialogs`](method/messages.getPeerDialogs/README.md) | Get dialog info of specified peers |
| [`messages.getPeerSettings`](method/messages.getPeerSettings/README.md) | Get peer settings |
| [`messages.getPersonalChannelHistory`](method/messages.getPersonalChannelHistory/README.md) | Fetch the message history of a user's personal channel |
| [`messages.getPinnedDialogs`](method/messages.getPinnedDialogs/README.md) | Get pinned dialogs |
| [`messages.getPinnedSavedDialogs`](method/messages.getPinnedSavedDialogs/README.md) | Get pinned saved dialogs, see here for more info |
| [`messages.getPollResults`](method/messages.getPollResults/README.md) | Get poll results |
| [`messages.getPollVotes`](method/messages.getPollVotes/README.md) | Get poll results for non-anonymous polls |
| [`messages.getPreparedInlineMessage`](method/messages.getPreparedInlineMessage/README.md) | Obtain a prepared inline message generated by a mini app: invoked when handling web\_app\_send\_prepared\_message events |
| [`messages.getQuickReplies`](method/messages.getQuickReplies/README.md) | Fetch basic info about all existing quick reply shortcuts |
| [`messages.getQuickReplyMessages`](method/messages.getQuickReplyMessages/README.md) | Fetch (a subset or all) messages in a quick reply shortcut |
| [`messages.getRecentLocations`](method/messages.getRecentLocations/README.md) | Get all recent live locations sent to a specific chat: returns up to 1 location message (messageMediaGeoLive) per chat participant |
| [`messages.getRecentReactions`](method/messages.getRecentReactions/README.md) | Get recently used message reactions |
| [`messages.getRecentStickers`](method/messages.getRecentStickers/README.md) | Get recent stickers |
| [`messages.getReplies`](method/messages.getReplies/README.md) | Get messages in a reply thread |
| [`messages.getRichMessage`](method/messages.getRichMessage/README.md) |  |
| [`messages.getSavedDialogs`](method/messages.getSavedDialogs/README.md) | Returns the current saved dialog list or monoforum topic list |
| [`messages.getSavedDialogsByID`](method/messages.getSavedDialogsByID/README.md) | Obtain information about specific saved message dialogs or monoforum topics |
| [`messages.getSavedGifs`](method/messages.getSavedGifs/README.md) | Get saved GIFs |
| [`messages.getSavedHistory`](method/messages.getSavedHistory/README.md) | Fetch saved messages forwarded from a specific peer, or fetch messages from a monoforum topic |
| [`messages.getSavedReactionTags`](method/messages.getSavedReactionTags/README.md) | Fetch the full list of saved message tags created by the user |
| [`messages.getScheduledHistory`](method/messages.getScheduledHistory/README.md) | Get scheduled messages |
| [`messages.getScheduledMessages`](method/messages.getScheduledMessages/README.md) | Get scheduled messages |
| [`messages.getSearchCounters`](method/messages.getSearchCounters/README.md) | Get the number of results that would be found by a messages.search call with the same parameters |
| [`messages.getSearchResultsCalendar`](method/messages.getSearchResultsCalendar/README.md) | Returns information about the next messages of the specified type in the chat split by days |
| [`messages.getSearchResultsPositions`](method/messages.getSearchResultsPositions/README.md) | Returns sparse positions of messages of the specified type in the chat to be used for shared media scroll implementation |
| [`messages.getShareThemeBackdrops`](method/messages.getShareThemeBackdrops/README.md) |  |
| [`messages.getSplitRanges`](method/messages.getSplitRanges/README.md) | Get message ranges for saving the user's chat history |
| [`messages.getSponsoredMessages`](method/messages.getSponsoredMessages/README.md) | Get a list of sponsored messages for a peer, see here for more info |
| [`messages.getStickers`](method/messages.getStickers/README.md) | Get stickers by emoji |
| [`messages.getStickerSet`](method/messages.getStickerSet/README.md) | Get info about a stickerset |
| [`messages.getSuggestedDialogFilters`](method/messages.getSuggestedDialogFilters/README.md) | Get suggested folders |
| [`messages.getTopReactions`](method/messages.getTopReactions/README.md) | Got popular message reactions |
| [`messages.getTranscriptionLangs`](method/messages.getTranscriptionLangs/README.md) |  |
| [`messages.getUnreadMentions`](method/messages.getUnreadMentions/README.md) | Get unread messages where we were mentioned |
| [`messages.getUnreadPollVotes`](method/messages.getUnreadPollVotes/README.md) | Get messages containing polls with unread votes |
| [`messages.getUnreadReactions`](method/messages.getUnreadReactions/README.md) | Get unread reactions to messages you sent |
| [`messages.getWebPage`](method/messages.getWebPage/README.md) | Get instant view page |
| [`messages.getWebPagePreview`](method/messages.getWebPagePreview/README.md) | Get preview of webpage |
| [`messages.getWidgetPublicData`](method/messages.getWidgetPublicData/README.md) |  |
| [`messages.hideAllChatJoinRequests`](method/messages.hideAllChatJoinRequests/README.md) | Dismiss or approve all join requests related to a specific chat or channel |
| [`messages.hideChatJoinRequest`](method/messages.hideChatJoinRequest/README.md) | Dismiss or approve a chat join request related to a specific chat or channel |
| [`messages.hidePeerSettingsBar`](method/messages.hidePeerSettingsBar/README.md) | Should be called after the user hides the report spam/add as contact bar of a new chat, effectively prevents the user from executing the actions spec… |
| [`messages.importChatInvite`](method/messages.importChatInvite/README.md) | Import a chat invite and join a private chat/supergroup/channel |
| [`messages.initHistoryImport`](method/messages.initHistoryImport/README.md) | Import chat history from a foreign chat app into a specific Telegram chat, click here for more info about imported chats |
| [`messages.installStickerSet`](method/messages.installStickerSet/README.md) | Install a stickerset |
| [`messages.markDialogUnread`](method/messages.markDialogUnread/README.md) | Manually mark dialog as unread |
| [`messages.migrateChat`](method/messages.migrateChat/README.md) | Turn a basic group into a supergroup |
| [`messages.prolongWebView`](method/messages.prolongWebView/README.md) | Indicate to the server (from the user side) that the user is still using a web app |
| [`messages.rateTranscribedAudio`](method/messages.rateTranscribedAudio/README.md) | Rate transcribed voice message |
| [`messages.readDiscussion`](method/messages.readDiscussion/README.md) | Mark a thread as read |
| [`messages.readEncryptedHistory`](method/messages.readEncryptedHistory/README.md) | Marks message history within a secret chat as read |
| [`messages.readFeaturedStickers`](method/messages.readFeaturedStickers/README.md) | Mark new featured stickers as read |
| [`messages.readHistory`](method/messages.readHistory/README.md) | Marks message history as read |
| [`messages.readMentions`](method/messages.readMentions/README.md) | Mark mentions as read; can be used in forums but cannot be used in monoforums |
| [`messages.readMessageContents`](method/messages.readMessageContents/README.md) | Notifies the sender about the recipient having listened a voice message or watched a video, emitting an updateReadMessagesContents |
| [`messages.readPollVotes`](method/messages.readPollVotes/README.md) | Mark all unread poll votes in a chat as read |
| [`messages.readReactions`](method/messages.readReactions/README.md) | Mark message reactions as read |
| [`messages.readSavedHistory`](method/messages.readSavedHistory/README.md) | Mark messages as read in a monoforum topic |
| [`messages.receivedMessages`](method/messages.receivedMessages/README.md) | Confirms receipt of messages by a client, cancels PUSH-notification sending |
| [`messages.receivedQueue`](method/messages.receivedQueue/README.md) |  |
| [`messages.reorderPinnedDialogs`](method/messages.reorderPinnedDialogs/README.md) | Reorder pinned dialogs |
| [`messages.reorderPinnedForumTopics`](method/messages.reorderPinnedForumTopics/README.md) | Reorder pinned forum topics |
| [`messages.reorderPinnedSavedDialogs`](method/messages.reorderPinnedSavedDialogs/README.md) | Reorder pinned saved message dialogs |
| [`messages.reorderQuickReplies`](method/messages.reorderQuickReplies/README.md) | Reorder quick reply shortcuts |
| [`messages.reorderStickerSets`](method/messages.reorderStickerSets/README.md) | Reorder installed stickersets |
| [`messages.report`](method/messages.report/README.md) | Report a message in a chat for violation of telegram's Terms of Service |
| [`messages.reportEncryptedSpam`](method/messages.reportEncryptedSpam/README.md) | Report a secret chat for spam |
| [`messages.reportMessagesDelivery`](method/messages.reportMessagesDelivery/README.md) | Used for Telegram Gateway verification messages : indicate to the server that one or more messages were received by the client, if requested by the m… |
| [`messages.reportMusicListen`](method/messages.reportMusicListen/README.md) | Report the listening duration of a music track (audio document without the voice flag), see here for more info on the full flow |
| [`messages.reportReaction`](method/messages.reportReaction/README.md) | Report a message reaction |
| [`messages.reportReadMetrics`](method/messages.reportReadMetrics/README.md) | Report viewport read metrics for visible messages, indicating how long each message stayed in the chat viewport, see here for more info on the full f… |
| [`messages.reportSpam`](method/messages.reportSpam/README.md) | Report a new incoming chat for spam, if the peer settings of the chat allow us to do that |
| [`messages.reportSponsoredMessage`](method/messages.reportSponsoredMessage/README.md) | Report a sponsored message , see here for more info on the full flow |
| [`messages.requestAppWebView`](method/messages.requestAppWebView/README.md) | Open a bot mini app from a direct Mini App deep link, sending over user information after user confirmation |
| [`messages.requestChatJoinWebView`](method/messages.requestChatJoinWebView/README.md) |  |
| [`messages.requestEncryption`](method/messages.requestEncryption/README.md) | Sends a request to start a secret chat to the user |
| [`messages.requestMainWebView`](method/messages.requestMainWebView/README.md) | Open a Main Mini App |
| [`messages.requestSimpleWebView`](method/messages.requestSimpleWebView/README.md) | Open a bot mini app |
| [`messages.requestUrlAuth`](method/messages.requestUrlAuth/README.md) | Get more info about a Seamless Telegram Login authorization request, for more info click here |
| [`messages.requestWebView`](method/messages.requestWebView/README.md) | Open a bot mini app, sending over user information after user confirmation |
| [`messages.saveDefaultSendAs`](method/messages.saveDefaultSendAs/README.md) | Change the default peer that should be used when sending messages, reactions, poll votes to a specific group |
| [`messages.saveDraft`](method/messages.saveDraft/README.md) | Save a message draft associated to a chat |
| [`messages.saveGif`](method/messages.saveGif/README.md) | Add GIF to saved gifs list |
| [`messages.savePreparedInlineMessage`](method/messages.savePreparedInlineMessage/README.md) | Save a prepared inline message, to be shared by the user of the mini app using a web\_app\_send\_prepared\_message event |
| [`messages.saveRecentSticker`](method/messages.saveRecentSticker/README.md) | Add/remove sticker from recent stickers list |
| [`messages.search`](method/messages.search/README.md) | Search for messages |
| [`messages.searchCustomEmoji`](method/messages.searchCustomEmoji/README.md) | Look for custom emojis associated to a UTF8 emoji |
| [`messages.searchEmojiStickerSets`](method/messages.searchEmojiStickerSets/README.md) | Search for custom emoji stickersets |
| [`messages.searchGlobal`](method/messages.searchGlobal/README.md) | Search for messages and peers globally |
| [`messages.searchSentMedia`](method/messages.searchSentMedia/README.md) |  |
| [`messages.searchStickers`](method/messages.searchStickers/README.md) | Search for stickers using AI-powered keyword search |
| [`messages.searchStickerSets`](method/messages.searchStickerSets/README.md) | Search for stickersets |
| [`messages.sendBotRequestedPeer`](method/messages.sendBotRequestedPeer/README.md) | Send one or more chosen peers, as requested by a keyboardButtonRequestPeer button |
| [`messages.sendEncrypted`](method/messages.sendEncrypted/README.md) | Sends a text message to a secret chat |
| [`messages.sendEncryptedFile`](method/messages.sendEncryptedFile/README.md) | Sends a message with a file attachment to a secret chat |
| [`messages.sendEncryptedService`](method/messages.sendEncryptedService/README.md) | Sends a service message to a secret chat |
| [`messages.sendInlineBotResult`](method/messages.sendInlineBotResult/README.md) | Send a result obtained using messages.getInlineBotResults |
| [`messages.sendMedia`](method/messages.sendMedia/README.md) | Send a media |
| [`messages.sendMessage`](method/messages.sendMessage/README.md) | Sends a message to a chat |
| [`messages.sendMultiMedia`](method/messages.sendMultiMedia/README.md) | Send an album or grouped media |
| [`messages.sendPaidReaction`](method/messages.sendPaidReaction/README.md) | Sends one or more paid Telegram Star reactions , transferring Telegram Stars to a channel's balance |
| [`messages.sendQuickReplyMessages`](method/messages.sendQuickReplyMessages/README.md) | Send a quick reply shortcut |
| [`messages.sendReaction`](method/messages.sendReaction/README.md) | React to message |
| [`messages.sendScheduledMessages`](method/messages.sendScheduledMessages/README.md) | Send scheduled messages right away |
| [`messages.sendScreenshotNotification`](method/messages.sendScreenshotNotification/README.md) | Notify the other user in a private chat that a screenshot of the chat was taken |
| [`messages.sendVote`](method/messages.sendVote/README.md) | Vote in a poll |
| [`messages.sendWebViewData`](method/messages.sendWebViewData/README.md) | Used by the user to relay data from an opened reply keyboard bot mini app to the bot that owns it |
| [`messages.sendWebViewResultMessage`](method/messages.sendWebViewResultMessage/README.md) | Terminate webview interaction started with messages.requestWebView, sending the specified message to the chat on behalf of the user |
| [`messages.setBotCallbackAnswer`](method/messages.setBotCallbackAnswer/README.md) | Set the callback answer to a user button press (bots only) |
| [`messages.setBotGuestChatResult`](method/messages.setBotGuestChatResult/README.md) | Bots may use this method to answer a guest mode query received via an updateBotGuestChatQuery update, providing the message to post into the chat as… |
| [`messages.setBotPrecheckoutResults`](method/messages.setBotPrecheckoutResults/README.md) |  |
| [`messages.setBotShippingResults`](method/messages.setBotShippingResults/README.md) | If you sent an invoice requesting a shipping address and the parameter is\_flexible was specified, the bot will receive an updateBotShippingQuery upda… |
| [`messages.setBotWidgetQueryAnswer`](method/messages.setBotWidgetQueryAnswer/README.md) |  |
| [`messages.setChatAvailableReactions`](method/messages.setChatAvailableReactions/README.md) | Change the set of message reactions that can be used in a certain group, supergroup or channel |
| [`messages.setChatTheme`](method/messages.setChatTheme/README.md) | Change the chat theme of a certain chat, see here for more info |
| [`messages.setChatWallPaper`](method/messages.setChatWallPaper/README.md) | Set a custom wallpaper in a specific private chat with another user |
| [`messages.setDefaultHistoryTTL`](method/messages.setDefaultHistoryTTL/README.md) | Changes the default value of the Time-To-Live setting, applied to all new chats |
| [`messages.setDefaultReaction`](method/messages.setDefaultReaction/README.md) | Change default emoji reaction to use in the quick reaction menu: the value is synced across devices and can be fetched using help.getConfig, reaction… |
| [`messages.setEncryptedTyping`](method/messages.setEncryptedTyping/README.md) | Send typing event by the current user to a secret chat |
| [`messages.setGameScore`](method/messages.setGameScore/README.md) | Use this method to set the score of the specified user in a game sent as a normal message (bots only) |
| [`messages.setHistoryTTL`](method/messages.setHistoryTTL/README.md) | Set maximum Time-To-Live of all messages in the specified chat |
| [`messages.setInlineBotResults`](method/messages.setInlineBotResults/README.md) | Answer an inline query, for bots only |
| [`messages.setInlineGameScore`](method/messages.setInlineGameScore/README.md) | Use this method to set the score of the specified user in a game sent as an inline message (bots only) |
| [`messages.setShareTheme`](method/messages.setShareTheme/README.md) |  |
| [`messages.setTyping`](method/messages.setTyping/README.md) | Sends a current user typing event (see SendMessageAction for all event types) to a conversation partner or group |
| [`messages.startBot`](method/messages.startBot/README.md) | Start a conversation with a bot using a deep linking parameter |
| [`messages.startHistoryImport`](method/messages.startHistoryImport/README.md) |  |
| [`messages.summarizeText`](method/messages.summarizeText/README.md) | Summarize the contents of a message with AI, see here for more info |
| [`messages.toggleBotInAttachMenu`](method/messages.toggleBotInAttachMenu/README.md) | Enable or disable web bot attachment menu |
| [`messages.toggleDialogFilterTags`](method/messages.toggleDialogFilterTags/README.md) | Enable or disable folder tags |
| [`messages.toggleDialogPin`](method/messages.toggleDialogPin/README.md) | Pin/unpin a dialog |
| [`messages.toggleNoForwards`](method/messages.toggleNoForwards/README.md) | Enable or disable content protection on a channel, group or private chat |
| [`messages.togglePaidReactionPrivacy`](method/messages.togglePaidReactionPrivacy/README.md) | Changes the privacy of already sent paid reactions on a specific message |
| [`messages.togglePeerTranslations`](method/messages.togglePeerTranslations/README.md) | Show or hide the real-time chat translation popup for a certain chat |
| [`messages.toggleSavedDialogPin`](method/messages.toggleSavedDialogPin/README.md) | Pin or unpin a saved message dialog |
| [`messages.toggleStickerSets`](method/messages.toggleStickerSets/README.md) | Apply changes to multiple stickersets |
| [`messages.toggleSuggestedPostApproval`](method/messages.toggleSuggestedPostApproval/README.md) | Approve or reject a suggested post |
| [`messages.toggleTodoCompleted`](method/messages.toggleTodoCompleted/README.md) | Mark one or more items of a todo list as completed or not completed |
| [`messages.transcribeAudio`](method/messages.transcribeAudio/README.md) | Transcribe voice message |
| [`messages.transcribeAudioFile`](method/messages.transcribeAudioFile/README.md) |  |
| [`messages.translateRichMessage`](method/messages.translateRichMessage/README.md) |  |
| [`messages.translateText`](method/messages.translateText/README.md) | Translate a given text |
| [`messages.uninstallStickerSet`](method/messages.uninstallStickerSet/README.md) | Uninstall a stickerset |
| [`messages.unpinAllMessages`](method/messages.unpinAllMessages/README.md) | Unpin all pinned messages |
| [`messages.updateDialogFilter`](method/messages.updateDialogFilter/README.md) | Update folder |
| [`messages.updateDialogFiltersOrder`](method/messages.updateDialogFiltersOrder/README.md) | Reorder folders |
| [`messages.updatePinnedForumTopic`](method/messages.updatePinnedForumTopic/README.md) | Pin or unpin forum topics |
| [`messages.updatePinnedMessage`](method/messages.updatePinnedMessage/README.md) | Pin a message |
| [`messages.updateSavedReactionTag`](method/messages.updateSavedReactionTag/README.md) | Update the description of a saved message tag |
| [`messages.uploadEncryptedFile`](method/messages.uploadEncryptedFile/README.md) | Upload encrypted file and associate it to a secret chat (without actually sending it to the chat) |
| [`messages.uploadImportedMedia`](method/messages.uploadImportedMedia/README.md) | Upload a media file associated with an imported chat, click here for more info |
| [`messages.uploadMedia`](method/messages.uploadMedia/README.md) | Upload a file and associate it to a chat (without actually sending it to the chat) |
| [`messages.viewSponsoredMessage`](method/messages.viewSponsoredMessage/README.md) | Mark a specific sponsored message as read |

## mtproto

| Method | Description |
| --- | --- |
| [`destroy_auth_key`](method/destroy_auth_key/README.md) |  |
| [`destroy_session`](method/destroy_session/README.md) |  |
| [`get_future_salts`](method/get_future_salts/README.md) |  |
| [`ping`](method/ping/README.md) |  |
| [`ping_delay_disconnect`](method/ping_delay_disconnect/README.md) |  |
| [`req_DH_params`](method/req_DH_params/README.md) |  |
| [`req_pq`](method/req_pq/README.md) |  |
| [`req_pq_multi`](method/req_pq_multi/README.md) |  |
| [`rpc_drop_answer`](method/rpc_drop_answer/README.md) |  |
| [`set_client_DH_params`](method/set_client_DH_params/README.md) |  |

## payments

| Method | Description |
| --- | --- |
| [`payments.applyGiftCode`](method/payments.applyGiftCode/README.md) | Apply a Telegram Premium giftcode |
| [`payments.assignAppStoreTransaction`](method/payments.assignAppStoreTransaction/README.md) | Informs server about a purchase made through the App Store: for official applications only |
| [`payments.assignPlayMarketTransaction`](method/payments.assignPlayMarketTransaction/README.md) | Informs server about a purchase made through the Play Store: for official applications only |
| [`payments.botCancelStarsSubscription`](method/payments.botCancelStarsSubscription/README.md) | Cancel a bot subscription |
| [`payments.canPurchaseStore`](method/payments.canPurchaseStore/README.md) | Checks whether a purchase is possible. Must be called before in-store purchase, official apps only |
| [`payments.changeStarsSubscription`](method/payments.changeStarsSubscription/README.md) | Activate or deactivate a Telegram Star subscription |
| [`payments.checkCanSendGift`](method/payments.checkCanSendGift/README.md) | Check if the specified gift can be sent |
| [`payments.checkGiftCode`](method/payments.checkGiftCode/README.md) | Obtain information about a Telegram Premium giftcode |
| [`payments.clearSavedInfo`](method/payments.clearSavedInfo/README.md) | Clear saved payment information |
| [`payments.connectStarRefBot`](method/payments.connectStarRefBot/README.md) | Join a bot's affiliate program, becoming an affiliate |
| [`payments.convertStarGift`](method/payments.convertStarGift/README.md) | Convert a received gift into Telegram Stars: this will permanently destroy the gift, converting it into starGift.convert\_stars Telegram Stars, added… |
| [`payments.craftStarGift`](method/payments.craftStarGift/README.md) | Craft a new collectible gift by combining 1 to 4 owned collectible gifts of the same base gift type |
| [`payments.createOnrampSession`](method/payments.createOnrampSession/README.md) |  |
| [`payments.createStarGiftCollection`](method/payments.createStarGiftCollection/README.md) | Create a star gift collection |
| [`payments.deleteStarGift`](method/payments.deleteStarGift/README.md) |  |
| [`payments.deleteStarGiftCollection`](method/payments.deleteStarGiftCollection/README.md) | Delete a star gift collection |
| [`payments.depositStarGift`](method/payments.depositStarGift/README.md) |  |
| [`payments.displayStarGift`](method/payments.displayStarGift/README.md) |  |
| [`payments.editConnectedStarRefBot`](method/payments.editConnectedStarRefBot/README.md) | Leave a bot's affiliate program |
| [`payments.exportInvoice`](method/payments.exportInvoice/README.md) | Generate an invoice deep link |
| [`payments.fulfillStarsSubscription`](method/payments.fulfillStarsSubscription/README.md) | Re-join a private channel associated to an active Telegram Star subscription |
| [`payments.getBankCardData`](method/payments.getBankCardData/README.md) | Get info about a credit card |
| [`payments.getConnectedStarRefBot`](method/payments.getConnectedStarRefBot/README.md) | Fetch info about a specific bot affiliation |
| [`payments.getConnectedStarRefBots`](method/payments.getConnectedStarRefBots/README.md) | Fetch all affiliations we have created for a certain peer |
| [`payments.getCraftStarGifts`](method/payments.getCraftStarGifts/README.md) | Obtain owned collectible gifts of a specific type that can be used for crafting |
| [`payments.getCurrencyRates`](method/payments.getCurrencyRates/README.md) |  |
| [`payments.getGiveawayInfo`](method/payments.getGiveawayInfo/README.md) | Obtain information about a Telegram Premium giveaway |
| [`payments.getOnrampAvailability`](method/payments.getOnrampAvailability/README.md) |  |
| [`payments.getOnrampBaseCurrencies`](method/payments.getOnrampBaseCurrencies/README.md) |  |
| [`payments.getOnrampLimits`](method/payments.getOnrampLimits/README.md) |  |
| [`payments.getOnrampProviders`](method/payments.getOnrampProviders/README.md) |  |
| [`payments.getOnrampQuote`](method/payments.getOnrampQuote/README.md) |  |
| [`payments.getPaymentForm`](method/payments.getPaymentForm/README.md) | Get a payment form |
| [`payments.getPaymentReceipt`](method/payments.getPaymentReceipt/README.md) | Get payment receipt |
| [`payments.getPremiumGiftCodeOptions`](method/payments.getPremiumGiftCodeOptions/README.md) | Obtain a list of Telegram Premium giveaway/gift code options |
| [`payments.getResaleStarGifts`](method/payments.getResaleStarGifts/README.md) | Get collectible gifts of a specific type currently on resale, see here for more info |
| [`payments.getSavedInfo`](method/payments.getSavedInfo/README.md) | Get saved payment information |
| [`payments.getSavedStarGift`](method/payments.getSavedStarGift/README.md) | Fetch info about specific gifts owned by a peer we control |
| [`payments.getSavedStarGifts`](method/payments.getSavedStarGifts/README.md) | Fetch the full list of gifts owned, received or hosted by a peer |
| [`payments.getStarGiftActiveAuctions`](method/payments.getStarGiftActiveAuctions/README.md) | Fetches all currently active gift auctions the user has ever bid on (including auctions where the user was outbid and their bid was returned), as lon… |
| [`payments.getStarGiftAuctionAcquiredGifts`](method/payments.getStarGiftAuctionAcquiredGifts/README.md) | Fetches all the gifts that the current user won in an auction |
| [`payments.getStarGiftAuctionState`](method/payments.getStarGiftAuctionState/README.md) | Returns info about a collectible gift auction ; also subscribes the user to auction updates, see here for more info on the full flow |
| [`payments.getStarGiftCollections`](method/payments.getStarGiftCollections/README.md) | Fetches all star gift collections of a peer |
| [`payments.getStarGifts`](method/payments.getStarGifts/README.md) | Get a list of available gifts, see here for more info |
| [`payments.getStarGiftUpgradeAttributes`](method/payments.getStarGiftUpgradeAttributes/README.md) | Obtains the full list of just the collectible attributes that may appear for a gift type once it's upgraded to a collectible gift |
| [`payments.getStarGiftUpgradePreview`](method/payments.getStarGiftUpgradePreview/README.md) | Obtain a preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info |
| [`payments.getStarGiftWithdrawalUrl`](method/payments.getStarGiftWithdrawalUrl/README.md) | Convert a collectible gift to an NFT on the TON blockchain |
| [`payments.getStarsGiftOptions`](method/payments.getStarsGiftOptions/README.md) | Obtain a list of Telegram Stars gift options as starsGiftOption constructors |
| [`payments.getStarsGiveawayOptions`](method/payments.getStarsGiveawayOptions/README.md) | Fetch a list of star giveaway options |
| [`payments.getStarsRevenueAdsAccountUrl`](method/payments.getStarsRevenueAdsAccountUrl/README.md) | Returns a URL for a Telegram Ad platform account that can be used to set up advertisements for channel/bot in peer, paid using the Telegram Stars own… |
| [`payments.getStarsRevenueStats`](method/payments.getStarsRevenueStats/README.md) | Get Telegram Star revenue statistics |
| [`payments.getStarsRevenueWithdrawalUrl`](method/payments.getStarsRevenueWithdrawalUrl/README.md) | Withdraw funds from a channel or bot's star balance |
| [`payments.getStarsStatus`](method/payments.getStarsStatus/README.md) | Get the current Telegram Stars balance of the current account (with peer=inputPeerSelf), or the stars balance of the bot or channel specified in peer |
| [`payments.getStarsSubscriptions`](method/payments.getStarsSubscriptions/README.md) | Obtain a list of active, expired or cancelled Telegram Star subscriptions |
| [`payments.getStarsTopupOptions`](method/payments.getStarsTopupOptions/README.md) | Obtain a list of Telegram Stars topup options as starsTopupOption constructors |
| [`payments.getStarsTransactions`](method/payments.getStarsTransactions/README.md) | Fetch Telegram Stars transactions |
| [`payments.getStarsTransactionsByID`](method/payments.getStarsTransactionsByID/README.md) | Obtain info about Telegram Star transactions using specific transaction IDs |
| [`payments.getSuggestedStarRefBots`](method/payments.getSuggestedStarRefBots/README.md) | Obtain a list of suggested mini apps with available affiliate programs |
| [`payments.getUniqueStarGift`](method/payments.getUniqueStarGift/README.md) | Obtain info about a collectible gift using a slug obtained from a collectible gift link |
| [`payments.getUniqueStarGiftValueInfo`](method/payments.getUniqueStarGiftValueInfo/README.md) | Get information about the value of a collectible gift |
| [`payments.launchPrepaidGiveaway`](method/payments.launchPrepaidGiveaway/README.md) | Launch a prepaid giveaway |
| [`payments.refundStarsCharge`](method/payments.refundStarsCharge/README.md) | Refund a Telegram Stars transaction, see here for more info |
| [`payments.reorderStarGiftCollections`](method/payments.reorderStarGiftCollections/README.md) | Reorder the star gift collections on an owned peer's profile |
| [`payments.resolveStarGiftOffer`](method/payments.resolveStarGiftOffer/README.md) | Accept or decline a previously received collectible gift purchase offer , see here for the full flow |
| [`payments.saveStarGift`](method/payments.saveStarGift/README.md) | Display or remove a received or hosted gift from our profile |
| [`payments.sendPaymentForm`](method/payments.sendPaymentForm/README.md) | Send compiled payment form |
| [`payments.sendStarGiftOffer`](method/payments.sendStarGiftOffer/README.md) | Send an offer to purchase a collectible gift , see here for the full flow |
| [`payments.sendStarsForm`](method/payments.sendStarsForm/README.md) | Make a payment using Telegram Stars, see here for more info |
| [`payments.toggleChatStarGiftNotifications`](method/payments.toggleChatStarGiftNotifications/README.md) | Enables or disables the reception of notifications every time a gift is received by the specified channel, can only be invoked by admins with post\_me… |
| [`payments.toggleStarGiftsPinnedToTop`](method/payments.toggleStarGiftsPinnedToTop/README.md) | Pins a received gift on top of the profile of the user or owned channels by using payments.toggleStarGiftsPinnedToTop |
| [`payments.transferStarGift`](method/payments.transferStarGift/README.md) | Transfer a collectible gift to another user or channel: can only be used if transfer is free (i.e. messageActionStarGiftUnique.transfer\_stars is not… |
| [`payments.updateStarGiftCollection`](method/payments.updateStarGiftCollection/README.md) | Add or remove gifts from a star gift collection , or rename the collection |
| [`payments.updateStarGiftPrice`](method/payments.updateStarGiftPrice/README.md) | A collectible gift we own can be put up for sale on the gift marketplace with this method, see here for more info |
| [`payments.upgradeStarGift`](method/payments.upgradeStarGift/README.md) | Upgrade a gift to a collectible gift: can only be used if the upgrade was already paid by the gift sender; see here for more info on the full flow (i… |
| [`payments.validateRequestedInfo`](method/payments.validateRequestedInfo/README.md) | Submit requested order information for validation |
| [`payments.withdrawStarGift`](method/payments.withdrawStarGift/README.md) |  |

## phone

| Method | Description |
| --- | --- |
| [`phone.acceptCall`](method/phone.acceptCall/README.md) | Accept incoming call, see here for more info on the full flow |
| [`phone.checkGroupCall`](method/phone.checkGroupCall/README.md) | Check which of the specified source IDs the server still recognizes as joined to a group call. This method can be used with all group call types, see… |
| [`phone.confirmCall`](method/phone.confirmCall/README.md) | Complete phone call E2E encryption key exchange , see here for more info on the full flow |
| [`phone.createConferenceCall`](method/phone.createConferenceCall/README.md) | Create and optionally join a new conference call |
| [`phone.createGroupCall`](method/phone.createGroupCall/README.md) | Create a video chat or livestream, see here for the full flow |
| [`phone.declineConferenceCallInvite`](method/phone.declineConferenceCallInvite/README.md) | Decline a conference call invite |
| [`phone.deleteConferenceCallParticipants`](method/phone.deleteConferenceCallParticipants/README.md) | Remove participants from a conference call |
| [`phone.deleteGroupCallMessages`](method/phone.deleteGroupCallMessages/README.md) | Delete specific messages from the in-call message overlay of a video chat/livestream or live story, including in RTMP mode |
| [`phone.deleteGroupCallParticipantMessages`](method/phone.deleteGroupCallParticipantMessages/README.md) | As an admin, delete all messages from a specific participant in the in-call message overlay of a video chat/livestream or live story, including in RT… |
| [`phone.discardCall`](method/phone.discardCall/README.md) | Refuse or end running call, see here for more info on the full flow |
| [`phone.discardGroupCall`](method/phone.discardGroupCall/README.md) | Terminate a group call, ending the room for all participants. This method can be used with all group call types, see here for more info |
| [`phone.editGroupCallParticipant`](method/phone.editGroupCallParticipant/README.md) | Edit information about a participant of a non-RTMP video chat/livestream or conference. The raise\_hand field is only supported in video chats/livestr… |
| [`phone.editGroupCallTitle`](method/phone.editGroupCallTitle/README.md) | Edit the title of a video chat or livestream. This method cannot be used with live stories or conferences, see here for more info |
| [`phone.exportGroupCallInvite`](method/phone.exportGroupCallInvite/README.md) | Get an invite link for a public video chat/livestream |
| [`phone.getCallConfig`](method/phone.getCallConfig/README.md) | DEPRECATED: Get phone call configuration to be passed to the libtgvoip (deprecated) shared config |
| [`phone.getGroupCall`](method/phone.getGroupCall/README.md) | Get info about a group call and its participants |
| [`phone.getGroupCallChainBlocks`](method/phone.getGroupCallChainBlocks/README.md) | Fetch blocks from a conference call subchain ; handle the returned updateGroupCallChainBlocks as specified here |
| [`phone.getGroupCallJoinAs`](method/phone.getGroupCallJoinAs/README.md) | Get a list of peers that can be used to join a video chat or livestream , presenting yourself as a specific user/channel |
| [`phone.getGroupCallStars`](method/phone.getGroupCallStars/README.md) | Fetch a live story's total donations and top donors, see paid live story donations |
| [`phone.getGroupCallStreamChannels`](method/phone.getGroupCallStreamChannels/README.md) |  |
| [`phone.getGroupCallStreamRtmpUrl`](method/phone.getGroupCallStreamRtmpUrl/README.md) | Get the RTMP URL and stream key used by the single external streamer that publishes all audio and video for an RTMP-mode video chat, livestream or li… |
| [`phone.getGroupParticipants`](method/phone.getGroupParticipants/README.md) | Get group call participants |
| [`phone.inviteConferenceCallParticipant`](method/phone.inviteConferenceCallParticipant/README.md) | Invite a user to a conference call |
| [`phone.inviteToGroupCall`](method/phone.inviteToGroupCall/README.md) | Invite a set of users to a video chat/livestream ; cannot be used for live stories or conference calls |
| [`phone.joinGroupCall`](method/phone.joinGroupCall/README.md) | Join any group call type . Conference calls additionally require the E2E joining flow |
| [`phone.joinGroupCallPresentation`](method/phone.joinGroupCallPresentation/README.md) | Start screen sharing in a non-RTMP video chat/livestream or conference. Presentations are not supported in live stories or RTMP-mode video chats/live… |
| [`phone.leaveGroupCall`](method/phone.leaveGroupCall/README.md) | Leave a group call without ending it for other participants. This method can be used with all group call types, see here for more info |
| [`phone.leaveGroupCallPresentation`](method/phone.leaveGroupCallPresentation/README.md) | Stop screen sharing in a non-RTMP video chat/livestream or conference. Presentations are not supported in live stories or RTMP-mode video chats/lives… |
| [`phone.receivedCall`](method/phone.receivedCall/README.md) | Optional: notify the server that the user is currently busy in a call: this will automatically refuse all incoming phone calls until the current phon… |
| [`phone.requestCall`](method/phone.requestCall/README.md) | Start a telegram phone call, see here for more info on the full flow |
| [`phone.saveCallDebug`](method/phone.saveCallDebug/README.md) | Send phone call debug data to server |
| [`phone.saveCallLog`](method/phone.saveCallLog/README.md) | Deprecated: send libtgvoip phone call debug information |
| [`phone.saveDefaultGroupCallJoinAs`](method/phone.saveDefaultGroupCallJoinAs/README.md) | Set the default peer used to join a video chat/livestream associated with a specific dialog |
| [`phone.saveDefaultSendAs`](method/phone.saveDefaultSendAs/README.md) | Save the default peer displayed as the author of live story comments and reactions, see in-call messages |
| [`phone.sendConferenceCallBroadcast`](method/phone.sendConferenceCallBroadcast/README.md) | Submit a verification message to conference call subchain 1, see subchains |
| [`phone.sendGroupCallEncryptedMessage`](method/phone.sendGroupCallEncryptedMessage/README.md) | Send an E2E-encrypted message or emoji reaction to all participants of a conference call. This method can only be used with conferences; see here for… |
| [`phone.sendGroupCallMessage`](method/phone.sendGroupCallMessage/README.md) | Send an in-call message to all participants of a video chat/livestream or live story, including in RTMP mode, see here for more info |
| [`phone.sendSignalingData`](method/phone.sendSignalingData/README.md) | Send VoIP signaling data for an ongoing phone call |
| [`phone.setCallRating`](method/phone.setCallRating/README.md) | Rate a call, returns info about the rating message sent to the official VoIP bot, see here for more info on the full flow |
| [`phone.startScheduledGroupCall`](method/phone.startScheduledGroupCall/README.md) | Start a scheduled group call |
| [`phone.toggleGroupCallRecord`](method/phone.toggleGroupCallRecord/README.md) | Start or stop recording a video chat/livestream, see here for more info. The recorded audio and video streams will be automatically sent to Saved Mes… |
| [`phone.toggleGroupCallSettings`](method/phone.toggleGroupCallSettings/README.md) | Change group call settings. Each setting supports different group call types, see here for more info |
| [`phone.toggleGroupCallStartSubscription`](method/phone.toggleGroupCallStartSubscription/README.md) | Subscribe or unsubscribe to a scheduled group call |

## photos

| Method | Description |
| --- | --- |
| [`photos.deletePhotos`](method/photos.deletePhotos/README.md) | Deletes profile photos. The method returns a list of successfully deleted photo IDs |
| [`photos.getUserPhotos`](method/photos.getUserPhotos/README.md) | Returns the list of user photos |
| [`photos.updateProfilePhoto`](method/photos.updateProfilePhoto/README.md) | Installs a previously uploaded photo as a profile photo |
| [`photos.uploadContactProfilePhoto`](method/photos.uploadContactProfilePhoto/README.md) | Upload a custom profile picture for a contact, or suggest a new profile picture to a contact |
| [`photos.uploadProfilePhoto`](method/photos.uploadProfilePhoto/README.md) | Updates current user profile photo |

## premium

| Method | Description |
| --- | --- |
| [`premium.applyBoost`](method/premium.applyBoost/README.md) | Apply one or more boosts to a peer |
| [`premium.getBoostsList`](method/premium.getBoostsList/README.md) | Obtains info about the boosts that were applied to a certain channel or supergroup (admins only) |
| [`premium.getBoostsStatus`](method/premium.getBoostsStatus/README.md) | Gets the current number of boosts of a channel/supergroup |
| [`premium.getMyBoosts`](method/premium.getMyBoosts/README.md) | Obtain which peers are we currently boosting, and how many boost slots we have left |
| [`premium.getUserBoosts`](method/premium.getUserBoosts/README.md) | Returns the lists of boost that were applied to a channel/supergroup by a specific user (admins only) |

## smsjobs

| Method | Description |
| --- | --- |
| [`smsjobs.finishJob`](method/smsjobs.finishJob/README.md) | Finish an SMS job (official clients only) |
| [`smsjobs.getSmsJob`](method/smsjobs.getSmsJob/README.md) | Get info about an SMS job (official clients only) |
| [`smsjobs.getStatus`](method/smsjobs.getStatus/README.md) | Get SMS jobs status (official clients only) |
| [`smsjobs.isEligibleToJoin`](method/smsjobs.isEligibleToJoin/README.md) | Check if we can process SMS jobs (official clients only) |
| [`smsjobs.join`](method/smsjobs.join/README.md) | Enable SMS jobs (official clients only) |
| [`smsjobs.leave`](method/smsjobs.leave/README.md) | Disable SMS jobs (official clients only) |
| [`smsjobs.updateSettings`](method/smsjobs.updateSettings/README.md) | Update SMS job settings (official clients only) |

## stats

| Method | Description |
| --- | --- |
| [`stats.getBroadcastStats`](method/stats.getBroadcastStats/README.md) | Get channel statistics |
| [`stats.getMegagroupStats`](method/stats.getMegagroupStats/README.md) | Get supergroup statistics |
| [`stats.getMessagePublicForwards`](method/stats.getMessagePublicForwards/README.md) |  |
| [`stats.getMessageStats`](method/stats.getMessageStats/README.md) | Get message statistics |
| [`stats.getPollStats`](method/stats.getPollStats/README.md) | Get statistics for a poll sent in a message |
| [`stats.getStoryPublicForwards`](method/stats.getStoryPublicForwards/README.md) | Obtain forwards of a story as a message to public chats and reposts by public channels |
| [`stats.getStoryStats`](method/stats.getStoryStats/README.md) | Get statistics for a certain story |
| [`stats.loadAsyncGraph`](method/stats.loadAsyncGraph/README.md) | Load channel statistics graph asynchronously |

## stickers

| Method | Description |
| --- | --- |
| [`stickers.addStickerToSet`](method/stickers.addStickerToSet/README.md) | Add a sticker to a stickerset. The sticker set must have been created by the current user/bot |
| [`stickers.changeSticker`](method/stickers.changeSticker/README.md) | Update the keywords, emojis or mask coordinates of a sticker |
| [`stickers.changeStickerPosition`](method/stickers.changeStickerPosition/README.md) | Changes the absolute position of a sticker in the set to which it belongs. The sticker set must have been created by the current user/bot |
| [`stickers.checkShortName`](method/stickers.checkShortName/README.md) | Check whether the given short name is available |
| [`stickers.createStickerSet`](method/stickers.createStickerSet/README.md) | Create a stickerset |
| [`stickers.deleteStickerSet`](method/stickers.deleteStickerSet/README.md) | Deletes a stickerset we created |
| [`stickers.removeStickerFromSet`](method/stickers.removeStickerFromSet/README.md) | Remove a sticker from the set where it belongs. The sticker set must have been created by the current user/bot |
| [`stickers.renameStickerSet`](method/stickers.renameStickerSet/README.md) | Renames a stickerset |
| [`stickers.replaceSticker`](method/stickers.replaceSticker/README.md) | Replace a sticker in a stickerset |
| [`stickers.setStickerSetThumb`](method/stickers.setStickerSetThumb/README.md) | Set stickerset thumbnail |
| [`stickers.suggestShortName`](method/stickers.suggestShortName/README.md) | Suggests a short name for a given stickerpack name |

## stories

| Method | Description |
| --- | --- |
| [`stories.activateStealthMode`](method/stories.activateStealthMode/README.md) | Activates stories stealth mode, see here for more info |
| [`stories.canSendStory`](method/stories.canSendStory/README.md) | Check whether we can post stories as the specified peer |
| [`stories.createAlbum`](method/stories.createAlbum/README.md) | Creates a story album |
| [`stories.deleteAlbum`](method/stories.deleteAlbum/README.md) | Delete a story album |
| [`stories.deleteStories`](method/stories.deleteStories/README.md) | Deletes some posted stories |
| [`stories.editStory`](method/stories.editStory/README.md) | Edit an uploaded story |
| [`stories.exportStoryLink`](method/stories.exportStoryLink/README.md) | Generate a story deep link for a specific story |
| [`stories.getAlbums`](method/stories.getAlbums/README.md) | Get story albums created by a peer |
| [`stories.getAlbumStories`](method/stories.getAlbumStories/README.md) | Get stories in a story album |
| [`stories.getAllReadPeerStories`](method/stories.getAllReadPeerStories/README.md) | Obtain the latest read story ID for all peers when first logging in, returned as a list of updateReadStories updates, see here for more info |
| [`stories.getAllStories`](method/stories.getAllStories/README.md) | Fetch the List of active (or active and hidden) stories, see here for more info on watching stories |
| [`stories.getChatsToSend`](method/stories.getChatsToSend/README.md) | Obtain a list of channels where the user can post stories |
| [`stories.getPeerMaxIDs`](method/stories.getPeerMaxIDs/README.md) | Get compact active story summaries for a set of peers |
| [`stories.getPeerStories`](method/stories.getPeerStories/README.md) | Fetch the full active story list of a specific peer |
| [`stories.getPinnedStories`](method/stories.getPinnedStories/README.md) | Fetch the stories pinned on a peer's profile |
| [`stories.getStoriesArchive`](method/stories.getStoriesArchive/README.md) | Fetch the story archive of a peer we control |
| [`stories.getStoriesByID`](method/stories.getStoriesByID/README.md) | Obtain full info about a set of stories by their IDs |
| [`stories.getStoriesViews`](method/stories.getStoriesViews/README.md) | Obtain info about the view count, forward count, reactions and recent viewers of one or more stories |
| [`stories.getStoryReactionsList`](method/stories.getStoryReactionsList/README.md) | Get the reaction and interaction list of a story posted to a channel, along with the sender of each reaction |
| [`stories.getStoryViewsList`](method/stories.getStoryViewsList/README.md) | Obtain the list of users that have viewed a specific story we posted |
| [`stories.incrementStoryViews`](method/stories.incrementStoryViews/README.md) | Increment the view counter of one or more stories |
| [`stories.readStories`](method/stories.readStories/README.md) | Mark all stories up to a certain ID as read, for a given peer; will emit an updateReadStories update to all logged-in sessions |
| [`stories.reorderAlbums`](method/stories.reorderAlbums/README.md) | Reorder story albums on a profile |
| [`stories.report`](method/stories.report/README.md) | Report a story |
| [`stories.searchPosts`](method/stories.searchPosts/README.md) | Globally search for stories using a hashtag or a location media area, see here for more info on the full flow |
| [`stories.sendReaction`](method/stories.sendReaction/README.md) | React to a story |
| [`stories.sendStory`](method/stories.sendStory/README.md) | Uploads a Telegram Story |
| [`stories.startLive`](method/stories.startLive/README.md) | Start a live story, optionally using RTMP livestream mode, see here for the full flow |
| [`stories.toggleAllStoriesHidden`](method/stories.toggleAllStoriesHidden/README.md) | Hide the active stories of a specific peer, preventing them from being displayed on the action bar on the homescreen |
| [`stories.togglePeerStoriesHidden`](method/stories.togglePeerStoriesHidden/README.md) | Hide the active stories of a user, preventing them from being displayed on the action bar on the homescreen, see here for more info |
| [`stories.togglePinned`](method/stories.togglePinned/README.md) | Pin or unpin one or more stories |
| [`stories.togglePinnedToTop`](method/stories.togglePinnedToTop/README.md) | Pin some stories to the top of the profile, see here for more info |
| [`stories.updateAlbum`](method/stories.updateAlbum/README.md) | Rename a story albums , or add, delete or reorder stories in it |

## toncenter

| Method | Description |
| --- | --- |
| [`toncenter.getStreamingUrl`](method/toncenter.getStreamingUrl/README.md) |  |
| [`toncenter.performApiRequest`](method/toncenter.performApiRequest/README.md) |  |

## updates

| Method | Description |
| --- | --- |
| [`updates.getChannelDifference`](method/updates.getChannelDifference/README.md) | Returns the difference between the current state of updates of a certain channel and transmitted |
| [`updates.getDifference`](method/updates.getDifference/README.md) | Get new updates |
| [`updates.getState`](method/updates.getState/README.md) | Returns a current state of updates |

## upload

| Method | Description |
| --- | --- |
| [`upload.getCdnFile`](method/upload.getCdnFile/README.md) | Download a CDN file |
| [`upload.getCdnFileHashes`](method/upload.getCdnFileHashes/README.md) | Get SHA256 hashes for verifying downloaded CDN files |
| [`upload.getFile`](method/upload.getFile/README.md) | Returns content of a whole file or its part |
| [`upload.getFileHashes`](method/upload.getFileHashes/README.md) | Get SHA256 hashes for verifying downloaded files |
| [`upload.getWebFile`](method/upload.getWebFile/README.md) | Returns content of a web file, by proxying the request through telegram, see the webfile docs for more info |
| [`upload.reuploadCdnFile`](method/upload.reuploadCdnFile/README.md) | Request a reupload of a certain file to a CDN DC |
| [`upload.saveBigFilePart`](method/upload.saveBigFilePart/README.md) | Saves a part of a large file (over 10 MB in size) to be later passed to one of the methods |
| [`upload.saveFilePart`](method/upload.saveFilePart/README.md) | Saves a part of file for further sending to one of the methods |

## users

| Method | Description |
| --- | --- |
| [`users.getFullUser`](method/users.getFullUser/README.md) | Returns extended user info by ID |
| [`users.getRequirementsToContact`](method/users.getRequirementsToContact/README.md) | Check whether we can write to the specified users, used to implement bulk checks for Premium-only messages and paid messages |
| [`users.getSavedMusic`](method/users.getSavedMusic/README.md) | Get songs pinned to the user's profile, see here for more info |
| [`users.getSavedMusicByID`](method/users.getSavedMusicByID/README.md) | Check if the passed songs are still pinned to the user's profile, or refresh the file references of songs pinned on a user's profile see here for mor… |
| [`users.getUsers`](method/users.getUsers/README.md) | Returns basic user info according to their identifiers |
| [`users.setSecureValueErrors`](method/users.setSecureValueErrors/README.md) | Notify the user that the sent passport data contains some errors The user will not be able to re-submit their Passport data to you until the errors a… |
| [`users.suggestBirthday`](method/users.suggestBirthday/README.md) | Suggest a birthday to another user, see here for more info on birthdays in the API |

## wallet

| Method | Description |
| --- | --- |
| [`wallet.disableBackup`](method/wallet.disableBackup/README.md) |  |
| [`wallet.enableBackup`](method/wallet.enableBackup/README.md) |  |
| [`wallet.exportSecretPhrase`](method/wallet.exportSecretPhrase/README.md) |  |
| [`wallet.fetchEncryptedSecretPhrasePart`](method/wallet.fetchEncryptedSecretPhrasePart/README.md) |  |
| [`wallet.getBackupHolderDcs`](method/wallet.getBackupHolderDcs/README.md) |  |
| [`wallet.getExistingWaltBalance`](method/wallet.getExistingWaltBalance/README.md) |  |
| [`wallet.getGaslessInfo`](method/wallet.getGaslessInfo/README.md) |  |
| [`wallet.getNfts`](method/wallet.getNfts/README.md) |  |
| [`wallet.getProofChallenge`](method/wallet.getProofChallenge/README.md) |  |
| [`wallet.getState`](method/wallet.getState/README.md) |  |
| [`wallet.getTransactions`](method/wallet.getTransactions/README.md) |  |
| [`wallet.getTransactionsByIDs`](method/wallet.getTransactionsByIDs/README.md) |  |
| [`wallet.getTransactionsByMsgHash`](method/wallet.getTransactionsByMsgHash/README.md) |  |
| [`wallet.getUserAddresses`](method/wallet.getUserAddresses/README.md) |  |
| [`wallet.replaceWallet`](method/wallet.replaceWallet/README.md) |  |
| [`wallet.sendTransfer`](method/wallet.sendTransfer/README.md) |  |
| [`wallet.setCardStickers`](method/wallet.setCardStickers/README.md) |  |
| [`wallet.tonConnectClaimRequest`](method/wallet.tonConnectClaimRequest/README.md) |  |
| [`wallet.tonConnectCloseSession`](method/wallet.tonConnectCloseSession/README.md) |  |
| [`wallet.tonConnectCreateSession`](method/wallet.tonConnectCreateSession/README.md) |  |
| [`wallet.tonConnectGetPending`](method/wallet.tonConnectGetPending/README.md) |  |
| [`wallet.tonConnectGetSessions`](method/wallet.tonConnectGetSessions/README.md) |  |
| [`wallet.tonConnectNextEventId`](method/wallet.tonConnectNextEventId/README.md) |  |
| [`wallet.tonConnectRegisterKey`](method/wallet.tonConnectRegisterKey/README.md) |  |
| [`wallet.tonConnectSubmitConnectResult`](method/wallet.tonConnectSubmitConnectResult/README.md) |  |
| [`wallet.tonConnectSubmitResponse`](method/wallet.tonConnectSubmitResponse/README.md) |  |
