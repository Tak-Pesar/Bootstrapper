[Overview](README.md) / Types

# Types

697 boxed types , grouped by namespace and family

[global](#global) 419 , [account](#account) 29 , [aicompose](#aicompose) 1 , [auth](#auth) 10 , [bots](#bots) 6 , [channels](#channels) 5 , [chatlists](#chatlists) 4 , [communities](#communities) 2 , [contacts](#contacts) 8 , [ephemeral](#ephemeral) 1 , [fragment](#fragment) 1 , [help](#help) 21 , [messages](#messages) 68 , [mtproto](#mtproto) 24 , [payments](#payments) 30 , [phone](#phone) 8 , [photos](#photos) 2 , [premium](#premium) 3 , [secret](#secret) 10 , [smsjobs](#smsjobs) 2 , [stats](#stats) 6 , [stickers](#stickers) 1 , [storage](#storage) 1 , [stories](#stories) 9 , [toncenter](#toncenter) 2 , [updates](#updates) 3 , [upload](#upload) 3 , [users](#users) 3 , [wallet](#wallet) 15

## global

| Type | Constructors | Description |
| --- | --- | --- |
| [`AccountDaysTTL`](type/AccountDaysTTL/README.md) | 1 | Time-to-live of current account |
| [`AiComposeTone`](type/AiComposeTone/README.md) | 2 | An AI composer tone , used to rephrase messages in a specific style with the AI message composer |
| [`AiComposeToneExample`](type/AiComposeToneExample/README.md) | 1 | An example showing how an AI composer tone rephrases a message, used as a preview in the tone picker |
| [`AttachMenuBot`](type/AttachMenuBot/README.md) | 1 | Represents a bot mini app that can be launched from the attachment menu |
| [`AttachMenuBotIcon`](type/AttachMenuBotIcon/README.md) | 1 | Represents an attachment menu icon for bot mini apps |
| [`AttachMenuBotIconColor`](type/AttachMenuBotIconColor/README.md) | 1 | Represents an attachment menu icon color for bot mini apps |
| [`AttachMenuBots`](type/AttachMenuBots/README.md) | 2 | Represents a list of bot mini apps that can be launched from the attachment menu |
| [`AttachMenuBotsBot`](type/AttachMenuBotsBot/README.md) | 1 | Represents a bot mini app that can be launched from the attachment menu |
| [`AttachMenuPeerType`](type/AttachMenuPeerType/README.md) | 5 | Indicates a supported peer type for a bot mini app attachment menu |
| [`AuctionBidLevel`](type/AuctionBidLevel/README.md) | 1 | Describes a bid in an auction |
| [`Authorization`](type/Authorization/README.md) | 1 | Represents a logged-in session |
| [`AutoDownloadSettings`](type/AutoDownloadSettings/README.md) | 1 | Media autodownload settings |
| [`AutoSaveException`](type/AutoSaveException/README.md) | 1 | Peer-specific autosave settings |
| [`AutoSaveSettings`](type/AutoSaveSettings/README.md) | 1 | Media autosave settings |
| [`AvailableEffect`](type/AvailableEffect/README.md) | 1 | Describes a message effect |
| [`AvailableReaction`](type/AvailableReaction/README.md) | 1 | Animations associated with a message reaction |
| [`BankCardOpenUrl`](type/BankCardOpenUrl/README.md) | 1 | Credit card info URL provided by the bank |
| [`BaseTheme`](type/BaseTheme/README.md) | 5 | Basic theme settings |
| [`Birthday`](type/Birthday/README.md) | 1 | Birthday information for a user |
| [`Bool`](type/Bool/README.md) | 2 | Boolean type |
| [`Boost`](type/Boost/README.md) | 1 | Info about one or more boosts applied by a specific user |
| [`BotApp`](type/BotApp/README.md) | 2 | Contains information about a direct link Mini App |
| [`BotAppSettings`](type/BotAppSettings/README.md) | 1 | Mini app settings |
| [`BotBusinessConnection`](type/BotBusinessConnection/README.md) | 1 | Contains info about a bot business connection |
| [`BotCommand`](type/BotCommand/README.md) | 1 | Describes a bot command that can be used in a chat |
| [`BotCommandScope`](type/BotCommandScope/README.md) | 7 | Represents a scope where the bot commands, specified using bots.setBotCommands will be valid |
| [`BotInfo`](type/BotInfo/README.md) | 1 | Info about bots (available bot commands, etc) |
| [`BotInlineMessage`](type/BotInlineMessage/README.md) | 9 | Inline message |
| [`BotInlineResult`](type/BotInlineResult/README.md) | 2 | Results of an inline query |
| [`BotMenuButton`](type/BotMenuButton/README.md) | 3 | Indicates the action to execute when pressing the in-UI menu button for bots |
| [`BotPreviewMedia`](type/BotPreviewMedia/README.md) | 1 | Represents a Main Mini App preview media, see here for more info |
| [`BotVerification`](type/BotVerification/README.md) | 1 | Describes a bot verification icon |
| [`BotVerifierSettings`](type/BotVerifierSettings/README.md) | 1 | Info about the current verifier bot |
| [`BusinessAwayMessage`](type/BusinessAwayMessage/README.md) | 1 | Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacati… |
| [`BusinessAwayMessageSchedule`](type/BusinessAwayMessageSchedule/README.md) | 3 | Specifies when should the Telegram Business away messages be sent |
| [`BusinessBotRecipients`](type/BusinessBotRecipients/README.md) | 1 | Specifies the private chats that a connected business bot may receive messages and interact with |
| [`BusinessBotRights`](type/BusinessBotRights/README.md) | 1 | Business bot rights |
| [`BusinessChatLink`](type/BusinessChatLink/README.md) | 1 | Contains info about a business chat deep link created by the current account |
| [`BusinessGreetingMessage`](type/BusinessGreetingMessage/README.md) | 1 | Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity pe… |
| [`BusinessIntro`](type/BusinessIntro/README.md) | 1 | Telegram Business introduction |
| [`BusinessLocation`](type/BusinessLocation/README.md) | 1 | Represents the location of a Telegram Business |
| [`BusinessRecipients`](type/BusinessRecipients/README.md) | 1 | Specifies the chats that can receive Telegram Business away and greeting messages |
| [`BusinessWeeklyOpen`](type/BusinessWeeklyOpen/README.md) | 1 | A time interval, indicating the opening hours of a Telegram Business |
| [`BusinessWorkHours`](type/BusinessWorkHours/README.md) | 1 | Specifies a set of Telegram Business opening hours |
| [`ButtonType`](type/ButtonType/README.md) | 7 |  |
| [`CdnConfig`](type/CdnConfig/README.md) | 1 | Configuration for CDN file downloads |
| [`CdnPublicKey`](type/CdnPublicKey/README.md) | 1 | Public key to use only during handshakes to CDN DCs |
| [`ChannelAdminLogEvent`](type/ChannelAdminLogEvent/README.md) | 1 | An event in a channel admin log |
| [`ChannelAdminLogEventAction`](type/ChannelAdminLogEventAction/README.md) | 52 | Channel admin log event |
| [`ChannelAdminLogEventsFilter`](type/ChannelAdminLogEventsFilter/README.md) | 1 | Filter for fetching events in the channel admin log |
| [`ChannelLocation`](type/ChannelLocation/README.md) | 2 | Geographical location of supergroup (geogroups) |
| [`ChannelMessagesFilter`](type/ChannelMessagesFilter/README.md) | 2 | Filter for fetching only certain types of channel messages |
| [`ChannelParticipant`](type/ChannelParticipant/README.md) | 6 | Channel participant |
| [`ChannelParticipantsFilter`](type/ChannelParticipantsFilter/README.md) | 8 | Filter for fetching channel participants |
| [`Chat`](type/Chat/README.md) | 7 | Object defines a group |
| [`ChatAdminRights`](type/ChatAdminRights/README.md) | 1 | Represents the rights of an admin in a channel/supergroup |
| [`ChatAdminWithInvites`](type/ChatAdminWithInvites/README.md) | 1 | Info about chat invites generated by admins |
| [`ChatBannedRights`](type/ChatBannedRights/README.md) | 1 | Represents the rights of a normal user in a supergroup/channel/chat |
| [`ChatFull`](type/ChatFull/README.md) | 3 | Full info about a channel, supergroup, gigagroup or basic group |
| [`ChatInvite`](type/ChatInvite/README.md) | 3 | Chat invite |
| [`ChatInviteImporter`](type/ChatInviteImporter/README.md) | 1 | When and which user joined the chat using a chat invite |
| [`ChatOnlines`](type/ChatOnlines/README.md) | 1 | Number of online users in a chat |
| [`ChatParticipant`](type/ChatParticipant/README.md) | 3 | Details of a group member |
| [`ChatParticipants`](type/ChatParticipants/README.md) | 2 | Contains the full list of members of basic groups ; is NOT usable for supergroups/channels |
| [`ChatPhoto`](type/ChatPhoto/README.md) | 2 | Object defines a group profile photo |
| [`ChatReactions`](type/ChatReactions/README.md) | 3 | Available chat reactions |
| [`ChatTheme`](type/ChatTheme/README.md) | 2 | A chat theme |
| [`CodeSettings`](type/CodeSettings/README.md) | 1 | Settings for the code type to send |
| [`CommunityPeer`](type/CommunityPeer/README.md) | 1 |  |
| [`CommunityPeerRequest`](type/CommunityPeerRequest/README.md) | 1 |  |
| [`Config`](type/Config/README.md) | 1 | Object contains info on API configuring parameters |
| [`ConnectedBot`](type/ConnectedBot/README.md) | 1 | Contains info about a connected business bot |
| [`ConnectedBotStarRef`](type/ConnectedBotStarRef/README.md) | 1 | Info about an active affiliate program we have with a Mini App |
| [`Contact`](type/Contact/README.md) | 1 | A contact of the current user |
| [`ContactBirthday`](type/ContactBirthday/README.md) | 1 | Birthday information of a contact |
| [`ContactStatus`](type/ContactStatus/README.md) | 1 | Contact status: online / offline |
| [`CurrencyRate`](type/CurrencyRate/README.md) | 1 |  |
| [`DataJSON`](type/DataJSON/README.md) | 1 | Represent a JSON-encoded object |
| [`DcOption`](type/DcOption/README.md) | 1 | Information for connection to data center |
| [`DefaultHistoryTTL`](type/DefaultHistoryTTL/README.md) | 1 | Contains info about the default value of the Time-To-Live setting, applied to all new chats |
| [`Dialog`](type/Dialog/README.md) | 3 | Chat info |
| [`DialogFilter`](type/DialogFilter/README.md) | 3 | Dialog filter (folder ) |
| [`DialogFilterSuggested`](type/DialogFilterSuggested/README.md) | 1 | Suggested dialog filters (folder ) |
| [`DialogPeer`](type/DialogPeer/README.md) | 3 | Peer, or all peers in a folder |
| [`DisallowedGiftsSettings`](type/DisallowedGiftsSettings/README.md) | 1 | Disallow the reception of specific gift types |
| [`Document`](type/Document/README.md) | 2 | A document |
| [`DocumentAttribute`](type/DocumentAttribute/README.md) | 8 | Various possible attributes of a document (used to define if it's a sticker, a GIF, a video, a mask sticker, an image, an audio, and so on) |
| [`DraftMessage`](type/DraftMessage/README.md) | 2 | Represents a message draft |
| [`EmailVerification`](type/EmailVerification/README.md) | 3 | Email verification code or token |
| [`EmailVerifyPurpose`](type/EmailVerifyPurpose/README.md) | 3 | Email verification purpose |
| [`EmojiGroup`](type/EmojiGroup/README.md) | 3 | Represents an emoji category |
| [`EmojiKeyword`](type/EmojiKeyword/README.md) | 2 | Emoji keyword |
| [`EmojiKeywordsDifference`](type/EmojiKeywordsDifference/README.md) | 1 | New emoji keywords |
| [`EmojiLanguage`](type/EmojiLanguage/README.md) | 1 | Emoji language |
| [`EmojiList`](type/EmojiList/README.md) | 2 | Represents a list of custom emojis |
| [`EmojiStatus`](type/EmojiStatus/README.md) | 4 | Emoji status |
| [`EmojiURL`](type/EmojiURL/README.md) | 1 | Emoji URL |
| [`EncryptedChat`](type/EncryptedChat/README.md) | 5 | Object contains info on an encrypted chat |
| [`EncryptedFile`](type/EncryptedFile/README.md) | 2 | Seta an encrypted file |
| [`EncryptedMessage`](type/EncryptedMessage/README.md) | 2 | Object contains encrypted message |
| [`EphemeralMessage`](type/EphemeralMessage/README.md) | 1 |  |
| [`Error`](type/Error/README.md) | 1 | An object containing a query error |
| [`ExportedChatInvite`](type/ExportedChatInvite/README.md) | 2 | Exported chat invite |
| [`ExportedChatlistInvite`](type/ExportedChatlistInvite/README.md) | 1 | An exported chat folder deep link |
| [`ExportedContactToken`](type/ExportedContactToken/README.md) | 1 | Describes a temporary profile link |
| [`ExportedMessageLink`](type/ExportedMessageLink/README.md) | 1 | HTTP link and embed info of channel message |
| [`ExportedNoPaidMessagesToken`](type/ExportedNoPaidMessagesToken/README.md) | 1 |  |
| [`ExportedStoryLink`](type/ExportedStoryLink/README.md) | 1 | Represents a story deep link |
| [`FactCheck`](type/FactCheck/README.md) | 1 | Represents a fact-check created by an independent fact-checker |
| [`FileHash`](type/FileHash/README.md) | 1 | Hash of an uploaded file, to be checked for validity after download |
| [`Folder`](type/Folder/README.md) | 1 | A folder |
| [`FolderPeer`](type/FolderPeer/README.md) | 1 | Peer associated to folder |
| [`ForumTopic`](type/ForumTopic/README.md) | 2 | Contains information about a forum topic |
| [`FoundStory`](type/FoundStory/README.md) | 1 | A story found using global story search |
| [`Game`](type/Game/README.md) | 1 | Indicates an already sent game |
| [`GeoPoint`](type/GeoPoint/README.md) | 2 | Object defines a GeoPoint |
| [`GeoPointAddress`](type/GeoPointAddress/README.md) | 1 | Address optionally associated to a geoPoint |
| [`GlobalPrivacySettings`](type/GlobalPrivacySettings/README.md) | 1 | Global privacy settings |
| [`GroupCall`](type/GroupCall/README.md) | 2 | A group call |
| [`GroupCallDonor`](type/GroupCallDonor/README.md) | 1 | Describes a live story donor in the donation leaderboard |
| [`GroupCallMessage`](type/GroupCallMessage/README.md) | 1 | Represents an in-call message, emoji reaction , paid live story comment or standalone paid live story donation |
| [`GroupCallParticipant`](type/GroupCallParticipant/README.md) | 1 | Info about a group call participant |
| [`GroupCallParticipantVideo`](type/GroupCallParticipantVideo/README.md) | 1 | Info about a video stream |
| [`GroupCallParticipantVideoSourceGroup`](type/GroupCallParticipantVideoSourceGroup/README.md) | 1 | Describes a group of video synchronization source identifiers |
| [`GroupCallStreamChannel`](type/GroupCallStreamChannel/README.md) | 1 | Info about an RTMP stream in a group call or livestream |
| [`HighScore`](type/HighScore/README.md) | 1 | Game high score |
| [`ImportedContact`](type/ImportedContact/README.md) | 1 | Object contains info on a successfully imported contact |
| [`InlineBotSwitchPM`](type/InlineBotSwitchPM/README.md) | 1 | The bot requested the user to message them in private |
| [`InlineBotWebView`](type/InlineBotWebView/README.md) | 1 | Specifies an inline mode mini app button, shown on top of the inline query results list |
| [`InlineButtonType`](type/InlineButtonType/README.md) | 12 |  |
| [`InlineQueryPeerType`](type/InlineQueryPeerType/README.md) | 6 | Inline query peer type |
| [`InputAiComposeTone`](type/InputAiComposeTone/README.md) | 4 | References an AI composer tone , either a built-in default tone or a custom one (by ID or slug) |
| [`InputAppEvent`](type/InputAppEvent/README.md) | 1 | Object contains info about an event that occurred in the application |
| [`InputBotApp`](type/InputBotApp/README.md) | 2 | Used to fetch information about a direct link Mini App |
| [`InputBotInlineMessage`](type/InputBotInlineMessage/README.md) | 11 | Represents a sent inline message from the perspective of a bot |
| [`InputBotInlineMessageID`](type/InputBotInlineMessageID/README.md) | 2 | Represents a sent inline message from the perspective of a bot |
| [`InputBotInlineResult`](type/InputBotInlineResult/README.md) | 4 | Inline bot result |
| [`InputBusinessAwayMessage`](type/InputBusinessAwayMessage/README.md) | 1 | Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacati… |
| [`InputBusinessBotRecipients`](type/InputBusinessBotRecipients/README.md) | 1 | Specifies the private chats that a connected business bot may interact with |
| [`InputBusinessChatLink`](type/InputBusinessChatLink/README.md) | 1 | Contains info about a business chat deep link to be created by the current account |
| [`InputBusinessGreetingMessage`](type/InputBusinessGreetingMessage/README.md) | 1 | Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity pe… |
| [`InputBusinessIntro`](type/InputBusinessIntro/README.md) | 1 | Telegram Business introduction |
| [`InputBusinessRecipients`](type/InputBusinessRecipients/README.md) | 1 | Specifies the chats that can receive Telegram Business away and greeting messages |
| [`InputChannel`](type/InputChannel/README.md) | 3 | Represents a channel |
| [`InputChatlist`](type/InputChatlist/README.md) | 1 | Represents a folder |
| [`InputChatPhoto`](type/InputChatPhoto/README.md) | 3 | Defines a new group profile photo |
| [`InputChatTheme`](type/InputChatTheme/README.md) | 3 | Specifies a chat theme |
| [`InputCheckPasswordSRP`](type/InputCheckPasswordSRP/README.md) | 2 | Constructors for checking the validity of a 2FA SRP password |
| [`InputClientProxy`](type/InputClientProxy/README.md) | 1 | Info about an MTProxy used to connect |
| [`InputCollectible`](type/InputCollectible/README.md) | 2 | Represents a Fragment collectible |
| [`InputContact`](type/InputContact/README.md) | 1 | Object defines a contact from the user's phone book |
| [`InputDialogPeer`](type/InputDialogPeer/README.md) | 3 | Peer, or all peers in a certain folder |
| [`InputDocument`](type/InputDocument/README.md) | 2 | Defines a document for subsequent interaction |
| [`InputEncryptedChat`](type/InputEncryptedChat/README.md) | 1 | An e2e encrypted chat |
| [`InputEncryptedFile`](type/InputEncryptedFile/README.md) | 4 | Object sets encrypted file for attachment |
| [`InputFile`](type/InputFile/README.md) | 3 | Defines a file uploaded by the client |
| [`InputFileLocation`](type/InputFileLocation/README.md) | 10 | Defines the location of a file for download |
| [`InputFolderPeer`](type/InputFolderPeer/README.md) | 1 | Peer in a folder |
| [`InputGame`](type/InputGame/README.md) | 2 | A game to send |
| [`InputGeoPoint`](type/InputGeoPoint/README.md) | 2 | Defines a GeoPoint |
| [`InputGroupCall`](type/InputGroupCall/README.md) | 3 | Indicates a group call |
| [`InputInvoice`](type/InputInvoice/README.md) | 15 | An invoice |
| [`InputMedia`](type/InputMedia/README.md) | 22 | Defines media content of a message |
| [`InputMessage`](type/InputMessage/README.md) | 4 | A message |
| [`InputMessageReadMetric`](type/InputMessageReadMetric/README.md) | 1 | Read metric for a single message exposure, describing how long the message was visible in the chat viewport |
| [`InputNotifyPeer`](type/InputNotifyPeer/README.md) | 6 | Object defines the set of users and/or groups that generate notifications |
| [`InputPasskeyCredential`](type/InputPasskeyCredential/README.md) | 1 | Credential used to register a passkey or to log in with one |
| [`InputPasskeyResponse`](type/InputPasskeyResponse/README.md) | 2 | WebAuthn response generated by the authenticator when registering or logging in with a public-key passkey |
| [`InputPaymentCredentials`](type/InputPaymentCredentials/README.md) | 4 | Payment credentials |
| [`InputPeer`](type/InputPeer/README.md) | 7 | Peer |
| [`InputPeerNotifySettings`](type/InputPeerNotifySettings/README.md) | 1 | Notifications settings |
| [`InputPhoneCall`](type/InputPhoneCall/README.md) | 1 | Phone call |
| [`InputPhoto`](type/InputPhoto/README.md) | 2 | Defines a photo for further interaction |
| [`InputPrivacyKey`](type/InputPrivacyKey/README.md) | 14 | Privacy keys together with privacy rules indicate what can or can't someone do and are specified by a PrivacyKey constructor, and its input counterpa… |
| [`InputPrivacyRule`](type/InputPrivacyRule/README.md) | 12 | Privacy rules indicate who can or can't do something and are specified by a PrivacyRule, and its input counterpart InputPrivacyRule |
| [`InputQuickReplyShortcut`](type/InputQuickReplyShortcut/README.md) | 2 | Represents a quick reply shortcut |
| [`InputReplyTo`](type/InputReplyTo/README.md) | 4 | Contains info about a message or story to reply to |
| [`InputRichFile`](type/InputRichFile/README.md) | 2 |  |
| [`InputRichMessage`](type/InputRichMessage/README.md) | 3 |  |
| [`InputSavedStarGift`](type/InputSavedStarGift/README.md) | 3 | Points to a gift |
| [`InputSecureFile`](type/InputSecureFile/README.md) | 2 | Secure passport file, for more info see the passport docs |
| [`InputSecureValue`](type/InputSecureValue/README.md) | 1 | Secure value, for more info see the passport docs |
| [`InputSingleMedia`](type/InputSingleMedia/README.md) | 1 | A single media in an album or grouped media sent with messages.sendMultiMedia |
| [`InputStarGiftAuction`](type/InputStarGiftAuction/README.md) | 2 | Identifies a collectible gift auction , either by the ID of the linked collectible gift or by an auction deep link slug |
| [`InputStarsTransaction`](type/InputStarsTransaction/README.md) | 1 | Used to fetch info about a Telegram Star transaction |
| [`InputStickeredMedia`](type/InputStickeredMedia/README.md) | 2 | Represents a media with attached stickers |
| [`InputStickerSet`](type/InputStickerSet/README.md) | 12 | Represents a stickerset |
| [`InputStickerSetItem`](type/InputStickerSetItem/README.md) | 1 | Sticker |
| [`InputStorePaymentPurpose`](type/InputStorePaymentPurpose/README.md) | 8 | Info about a Telegram Premium purchase |
| [`InputTheme`](type/InputTheme/README.md) | 2 | Cloud theme |
| [`InputThemeSettings`](type/InputThemeSettings/README.md) | 1 | Theme settings |
| [`InputTonConnectOauthSession`](type/InputTonConnectOauthSession/README.md) | 1 |  |
| [`InputUser`](type/InputUser/README.md) | 4 | Defines a user for subsequent interaction |
| [`InputWalletCardSticker`](type/InputWalletCardSticker/README.md) | 1 |  |
| [`InputWalletReplacement`](type/InputWalletReplacement/README.md) | 2 |  |
| [`InputWallPaper`](type/InputWallPaper/README.md) | 3 | Wallpaper |
| [`InputWebDocument`](type/InputWebDocument/README.md) | 1 | Specifies a document that will have to be downloaded from the URL by the telegram servers |
| [`InputWebFileLocation`](type/InputWebFileLocation/README.md) | 3 | Location of remote file |
| [`Invoice`](type/Invoice/README.md) | 1 | Invoice |
| [`JoinChatBotResult`](type/JoinChatBotResult/README.md) | 4 |  |
| [`JSONObjectValue`](type/JSONObjectValue/README.md) | 1 | JSON key: value pair |
| [`JSONValue`](type/JSONValue/README.md) | 6 | JSON value |
| [`KeyboardButton`](type/KeyboardButton/README.md) | 1 | Bot or inline keyboard buttons |
| [`KeyboardButtonRow`](type/KeyboardButtonRow/README.md) | 1 | Bot or inline keyboard rows |
| [`KeyboardButtonStyle`](type/KeyboardButtonStyle/README.md) | 1 | This constructor allows setting a custom background color and custom emoji label for a button, see here for more info |
| [`KeyboardInlineButton`](type/KeyboardInlineButton/README.md) | 1 |  |
| [`KeyboardInlineButtonRow`](type/KeyboardInlineButtonRow/README.md) | 1 |  |
| [`LabeledPrice`](type/LabeledPrice/README.md) | 1 | Labeled pricetag |
| [`LangPackDifference`](type/LangPackDifference/README.md) | 1 | Language pack changes |
| [`LangPackLanguage`](type/LangPackLanguage/README.md) | 1 | Language pack language |
| [`LangPackString`](type/LangPackString/README.md) | 3 | Language pack string |
| [`MaskCoords`](type/MaskCoords/README.md) | 1 | Mask coordinates (if this is a mask sticker, attached to a photo) |
| [`MediaArea`](type/MediaArea/README.md) | 9 | Represents a story media area |
| [`MediaAreaCoordinates`](type/MediaAreaCoordinates/README.md) | 1 | Coordinates and size of a clickable rectangular area on top of a story |
| [`Message`](type/Message/README.md) | 3 | Object describing a message |
| [`MessageAction`](type/MessageAction/README.md) | 72 | Object describing actions connected to a service message |
| [`MessageEntity`](type/MessageEntity/README.md) | 26 | Message entities, representing styled text in a message |
| [`MessageExtendedMedia`](type/MessageExtendedMedia/README.md) | 2 | Paid media, see here for more info |
| [`MessageFwdHeader`](type/MessageFwdHeader/README.md) | 1 | Info about a forwarded message |
| [`MessageMedia`](type/MessageMedia/README.md) | 20 | Media |
| [`MessagePeerReaction`](type/MessagePeerReaction/README.md) | 1 | How a certain peer reacted to the message |
| [`MessagePeerVote`](type/MessagePeerVote/README.md) | 3 | How a user voted in a poll |
| [`MessageRange`](type/MessageRange/README.md) | 1 | Indicates a range of chat messages |
| [`MessageReactions`](type/MessageReactions/README.md) | 1 | Message reactions |
| [`MessageReactor`](type/MessageReactor/README.md) | 1 | Info about a user in the paid Star reactions leaderboard for a message |
| [`MessageReplies`](type/MessageReplies/README.md) | 1 | Info about post comments (for channels) or message replies (for groups) |
| [`MessageReplyHeader`](type/MessageReplyHeader/README.md) | 2 | Reply information |
| [`MessageReportOption`](type/MessageReportOption/README.md) | 1 | Report menu option |
| [`MessagesFilter`](type/MessagesFilter/README.md) | 18 | Object describes message filter |
| [`MessageViews`](type/MessageViews/README.md) | 1 | View, forward counter + info about replies of a specific message |
| [`MissingInvitee`](type/MissingInvitee/README.md) | 1 | Info about why a specific user could not be invited |
| [`MyBoost`](type/MyBoost/README.md) | 1 | Contains information about a single boost slot |
| [`NearestDc`](type/NearestDc/README.md) | 1 | Object contains info on nearest data center |
| [`NotificationSound`](type/NotificationSound/README.md) | 4 | Represents a notification sound |
| [`NotifyPeer`](type/NotifyPeer/README.md) | 6 | Object defines the set of users and/or groups that generate notifications |
| [`Null`](type/Null/README.md) | 1 | Object corresponds to an arbitrary empty object |
| [`OnrampAvailability`](type/OnrampAvailability/README.md) | 1 |  |
| [`OnrampLimits`](type/OnrampLimits/README.md) | 1 |  |
| [`OnrampMethodAvailability`](type/OnrampMethodAvailability/README.md) | 1 |  |
| [`OnrampProviderInfo`](type/OnrampProviderInfo/README.md) | 1 |  |
| [`OnrampQuote`](type/OnrampQuote/README.md) | 1 |  |
| [`OnrampSession`](type/OnrampSession/README.md) | 1 |  |
| [`OutboxReadDate`](type/OutboxReadDate/README.md) | 1 | Exact read date of a private message we sent to another user |
| [`Page`](type/Page/README.md) | 1 | Instant view page |
| [`PageBlock`](type/PageBlock/README.md) | 41 | Represents an instant view page element |
| [`PageButton`](type/PageButton/README.md) | 1 |  |
| [`PageCaption`](type/PageCaption/README.md) | 1 | Page caption |
| [`PageListItem`](type/PageListItem/README.md) | 2 | Item in block list |
| [`PageListOrderedItem`](type/PageListOrderedItem/README.md) | 2 | Represents an instant view ordered list |
| [`PageRelatedArticle`](type/PageRelatedArticle/README.md) | 1 | Related articles |
| [`PageTableCell`](type/PageTableCell/README.md) | 1 | Represents a table in an instant view table |
| [`PageTableRow`](type/PageTableRow/README.md) | 1 | Table row |
| [`PaidReactionPrivacy`](type/PaidReactionPrivacy/README.md) | 3 | Paid reaction privacy settings |
| [`Passkey`](type/Passkey/README.md) | 1 | Human-readable info about a passkey associated to an account, returned when creating a passkey or listing passkeys |
| [`PasswordKdfAlgo`](type/PasswordKdfAlgo/README.md) | 2 | Key derivation function to use when generating the password hash for SRP two-factor authorization |
| [`PaymentCharge`](type/PaymentCharge/README.md) | 1 | Charged payment |
| [`PaymentFormMethod`](type/PaymentFormMethod/README.md) | 1 | Represents a payment method |
| [`PaymentRequestedInfo`](type/PaymentRequestedInfo/README.md) | 1 | Requested payment info |
| [`PaymentSavedCredentials`](type/PaymentSavedCredentials/README.md) | 1 | Saved payment credentials |
| [`Peer`](type/Peer/README.md) | 3 | Identifier of a private chat, basic group, group or channel (see here for more info) |
| [`PeerBlocked`](type/PeerBlocked/README.md) | 1 | Info about a blocked user |
| [`PeerColor`](type/PeerColor/README.md) | 3 | Represents a color palette |
| [`PeerLocated`](type/PeerLocated/README.md) | 2 | Geolocated peer |
| [`PeerNotifySettings`](type/PeerNotifySettings/README.md) | 1 | Notification settings |
| [`PeerSettings`](type/PeerSettings/README.md) | 1 | List of actions that are possible when interacting with this user, to be shown as suggested actions in the chat bar |
| [`PeerStories`](type/PeerStories/README.md) | 1 | Stories associated to a peer |
| [`PendingSuggestion`](type/PendingSuggestion/README.md) | 1 | Represents a custom pending suggestion |
| [`PhoneCall`](type/PhoneCall/README.md) | 6 | Phone call |
| [`PhoneCallDiscardReason`](type/PhoneCallDiscardReason/README.md) | 5 | Why was the phone call discarded? |
| [`PhoneCallProtocol`](type/PhoneCallProtocol/README.md) | 1 | Phone call protocol |
| [`PhoneConnection`](type/PhoneConnection/README.md) | 2 | Phone call connection |
| [`Photo`](type/Photo/README.md) | 2 | Object describes a photo |
| [`PhotoSize`](type/PhotoSize/README.md) | 6 | Location of a certain size of a picture |
| [`Poll`](type/Poll/README.md) | 1 | Indicates a poll message |
| [`PollAnswer`](type/PollAnswer/README.md) | 2 | Indicates a possible answer to a poll |
| [`PollAnswerVoters`](type/PollAnswerVoters/README.md) | 1 | How users voted on a certain poll answer |
| [`PollResults`](type/PollResults/README.md) | 1 | Results of poll |
| [`PopularContact`](type/PopularContact/README.md) | 1 | Popular contact |
| [`PostAddress`](type/PostAddress/README.md) | 1 | Shipping address |
| [`PostInteractionCounters`](type/PostInteractionCounters/README.md) | 2 | Interaction counters |
| [`PremiumGiftCodeOption`](type/PremiumGiftCodeOption/README.md) | 1 | Giveaway option |
| [`PremiumSubscriptionOption`](type/PremiumSubscriptionOption/README.md) | 1 | Telegram Premium subscription option |
| [`PrepaidGiveaway`](type/PrepaidGiveaway/README.md) | 2 | Contains info about a prepaid giveaway |
| [`PrivacyKey`](type/PrivacyKey/README.md) | 14 | Privacy keys together with privacy rules indicate what can or can't someone do and are specified by a PrivacyKey constructor, and its input counterpa… |
| [`PrivacyRule`](type/PrivacyRule/README.md) | 12 | Privacy rules together with privacy keys indicate what can or can't someone do and are specified by a PrivacyRule constructor, and its input counterp… |
| [`ProfileTab`](type/ProfileTab/README.md) | 8 | Represents a tab of a profile page |
| [`PublicForward`](type/PublicForward/README.md) | 2 | Contains info about the forwards of a story as a message to public chats and reposts by public channels |
| [`QuickReply`](type/QuickReply/README.md) | 1 | A quick reply shortcut |
| [`Reaction`](type/Reaction/README.md) | 4 | Message reaction |
| [`ReactionCount`](type/ReactionCount/README.md) | 1 | Number of users that reacted with a certain emoji |
| [`ReactionNotificationsFrom`](type/ReactionNotificationsFrom/README.md) | 2 | Reaction notification settings |
| [`ReactionsNotifySettings`](type/ReactionsNotifySettings/README.md) | 1 | Reaction notification settings, see here for more info |
| [`ReadParticipantDate`](type/ReadParticipantDate/README.md) | 1 | Contains info about when a certain participant has read a message |
| [`ReceivedNotifyMessage`](type/ReceivedNotifyMessage/README.md) | 1 | Confirmation of message receipt |
| [`RecentMeUrl`](type/RecentMeUrl/README.md) | 5 | Recent t.me urls |
| [`RecentStory`](type/RecentStory/README.md) | 1 | Summary of a peer's active stories |
| [`ReplyMarkup`](type/ReplyMarkup/README.md) | 4 | Reply markup for bot and inline keyboards |
| [`ReportReason`](type/ReportReason/README.md) | 10 | Report reason |
| [`ReportResult`](type/ReportResult/README.md) | 3 | Represents a report menu or result |
| [`RequestedPeer`](type/RequestedPeer/README.md) | 3 | Info about a peer, shared by a user with the currently logged in bot using messages.sendBotRequestedPeer |
| [`RequestPeerType`](type/RequestPeerType/README.md) | 4 | Filtering criteria to use for the peer selection list shown to the user |
| [`RequirementToContact`](type/RequirementToContact/README.md) | 3 | Specifies a requirement that must be satisfied in order to contact a user |
| [`RestrictionReason`](type/RestrictionReason/README.md) | 1 | Restriction reason |
| [`RichButtonStyle`](type/RichButtonStyle/README.md) | 1 |  |
| [`RichMessage`](type/RichMessage/README.md) | 1 |  |
| [`RichText`](type/RichText/README.md) | 32 | Rich text |
| [`SavedContact`](type/SavedContact/README.md) | 1 | Saved contact |
| [`SavedDialog`](type/SavedDialog/README.md) | 2 | Represents a saved message dialog |
| [`SavedReactionTag`](type/SavedReactionTag/README.md) | 1 | Info about a saved message reaction tag |
| [`SavedStarGift`](type/SavedStarGift/README.md) | 1 | Represents a gift owned by a peer |
| [`SearchPostsFlood`](type/SearchPostsFlood/README.md) | 1 | Indicates if the specified global post search requires payment |
| [`SearchResultsCalendarPeriod`](type/SearchResultsCalendarPeriod/README.md) | 1 | Information about found messages sent on a specific day, used to split the messages in messages.searchResultsCalendar constructors by days |
| [`SearchResultsPosition`](type/SearchResultsPosition/README.md) | 1 | Information about a message in a specific position |
| [`SecureCredentialsEncrypted`](type/SecureCredentialsEncrypted/README.md) | 1 | Encrypted secure credentials |
| [`SecureData`](type/SecureData/README.md) | 1 | Secure passport data, for more info see the passport docs |
| [`SecureFile`](type/SecureFile/README.md) | 2 | Secure passport file, for more info see the passport docs |
| [`SecurePasswordKdfAlgo`](type/SecurePasswordKdfAlgo/README.md) | 3 | KDF algorithm to use for computing telegram passport hash |
| [`SecurePlainData`](type/SecurePlainData/README.md) | 2 | Plaintext verified passport data |
| [`SecureRequiredType`](type/SecureRequiredType/README.md) | 2 | Required secure file type |
| [`SecureSecretSettings`](type/SecureSecretSettings/README.md) | 1 | Telegram passport settings |
| [`SecureValue`](type/SecureValue/README.md) | 1 | Secure Telegram Passport value |
| [`SecureValueError`](type/SecureValueError/README.md) | 9 | Secure value error |
| [`SecureValueHash`](type/SecureValueHash/README.md) | 1 | Secure value hash |
| [`SecureValueType`](type/SecureValueType/README.md) | 13 | Secure value type |
| [`SendAsPeer`](type/SendAsPeer/README.md) | 1 | Indicates a peer that can be used to send messages |
| [`SendMessageAction`](type/SendMessageAction/README.md) | 22 | User actions. Use this to provide users with detailed info about their chat partner's actions: typing or sending attachments of all kinds |
| [`ShareTheme`](type/ShareTheme/README.md) | 4 |  |
| [`ShareThemeBackdropOption`](type/ShareThemeBackdropOption/README.md) | 1 |  |
| [`ShareThemeBackdrops`](type/ShareThemeBackdrops/README.md) | 2 |  |
| [`ShippingOption`](type/ShippingOption/README.md) | 1 | Shipping options |
| [`SmsJob`](type/SmsJob/README.md) | 1 | Info about an SMS job |
| [`SponsoredMessage`](type/SponsoredMessage/README.md) | 1 | A sponsored message |
| [`SponsoredMessageReportOption`](type/SponsoredMessageReportOption/README.md) | 1 | A report option for a sponsored message |
| [`SponsoredPeer`](type/SponsoredPeer/README.md) | 1 | A sponsored peer |
| [`StarGift`](type/StarGift/README.md) | 2 | Represents a star gift, see here for more info |
| [`StarGiftActiveAuctionState`](type/StarGiftActiveAuctionState/README.md) | 1 | Contains info about an auction where the user has placed a bid |
| [`StarGiftAttribute`](type/StarGiftAttribute/README.md) | 4 | An attribute of a collectible gift |
| [`StarGiftAttributeCounter`](type/StarGiftAttributeCounter/README.md) | 1 | Indicates the total number of gifts that have the specified attribute |
| [`StarGiftAttributeId`](type/StarGiftAttributeId/README.md) | 3 | Represents the identifier of a collectible gift attribute |
| [`StarGiftAttributeRarity`](type/StarGiftAttributeRarity/README.md) | 5 | Rarity of a collectible gift attribute, either as an exact permille value or as one of the named rarity tiers (uncommon, rare, epic, legendary) |
| [`StarGiftAuctionAcquiredGift`](type/StarGiftAuctionAcquiredGift/README.md) | 1 | Describes a gift that the current user won in an auction |
| [`StarGiftAuctionRound`](type/StarGiftAuctionRound/README.md) | 2 | Describes one or more rounds of a collectible gift auction , optionally extendable |
| [`StarGiftAuctionState`](type/StarGiftAuctionState/README.md) | 3 | State of a collectible gift auction : active/pending, finished, or unchanged with respect to a locally cached version |
| [`StarGiftAuctionUserState`](type/StarGiftAuctionUserState/README.md) | 1 | Contains information about the current user's state in an auction |
| [`StarGiftBackground`](type/StarGiftBackground/README.md) | 1 | Contains the default background palette of a gift type |
| [`StarGiftCollection`](type/StarGiftCollection/README.md) | 1 | Represents a star gift collection |
| [`StarGiftUpgradePrice`](type/StarGiftUpgradePrice/README.md) | 1 | Indicates the price for a gift upgrade starting from a specific point in time |
| [`StarRefProgram`](type/StarRefProgram/README.md) | 1 | Indo about an affiliate program offered by a bot |
| [`StarsAmount`](type/StarsAmount/README.md) | 2 | Describes a real (i.e. possibly decimal) amount of Telegram Stars |
| [`StarsGiftOption`](type/StarsGiftOption/README.md) | 1 | Telegram Stars gift option |
| [`StarsGiveawayOption`](type/StarsGiveawayOption/README.md) | 1 | Contains info about a Telegram Star giveaway option |
| [`StarsGiveawayWinnersOption`](type/StarsGiveawayWinnersOption/README.md) | 1 | Represents a possible option for the number of winners in a star giveaway |
| [`StarsRating`](type/StarsRating/README.md) | 1 | Represents the profile's star rating, see here for more info |
| [`StarsRevenueStatus`](type/StarsRevenueStatus/README.md) | 1 | Describes Telegram Star revenue balances |
| [`StarsSubscription`](type/StarsSubscription/README.md) | 1 | Represents a Telegram Star subscription |
| [`StarsSubscriptionPricing`](type/StarsSubscriptionPricing/README.md) | 1 | Pricing of a Telegram Star subscription |
| [`StarsTopupOption`](type/StarsTopupOption/README.md) | 1 | Telegram Stars topup option |
| [`StarsTransaction`](type/StarsTransaction/README.md) | 1 | Represents a Telegram Stars transaction |
| [`StarsTransactionPeer`](type/StarsTransactionPeer/README.md) | 8 | Source of an incoming Telegram Star transaction, or its recipient for outgoing Telegram Star transactions |
| [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev/README.md) | 1 | Channel statistics value pair |
| [`StatsDateRangeDays`](type/StatsDateRangeDays/README.md) | 1 | Channel statistics date range |
| [`StatsGraph`](type/StatsGraph/README.md) | 3 | Channel statistics graph |
| [`StatsGroupTopAdmin`](type/StatsGroupTopAdmin/README.md) | 1 | Most active admin in a supergroup |
| [`StatsGroupTopInviter`](type/StatsGroupTopInviter/README.md) | 1 | Most active inviter in a supergroup |
| [`StatsGroupTopPoster`](type/StatsGroupTopPoster/README.md) | 1 | Most active user in a supergroup |
| [`StatsPercentValue`](type/StatsPercentValue/README.md) | 1 | Channel statistics percentage |
| [`StatsURL`](type/StatsURL/README.md) | 1 | URL with chat statistics |
| [`StickerKeyword`](type/StickerKeyword/README.md) | 1 | Keywords for a certain sticker |
| [`StickerPack`](type/StickerPack/README.md) | 1 | Stickerpack |
| [`StickerSet`](type/StickerSet/README.md) | 1 | Represents a stickerset (stickerpack) |
| [`StickerSetCovered`](type/StickerSetCovered/README.md) | 4 | Stickerset preview |
| [`StoriesStealthMode`](type/StoriesStealthMode/README.md) | 1 | Story stealth mode status |
| [`StoryAlbum`](type/StoryAlbum/README.md) | 1 | Represents a story album |
| [`StoryFwdHeader`](type/StoryFwdHeader/README.md) | 1 | Contains info about the original poster of a reposted story |
| [`StoryItem`](type/StoryItem/README.md) | 3 | Represents a Telegram Story |
| [`StoryReaction`](type/StoryReaction/README.md) | 3 | How a certain peer reacted to or interacted with a story |
| [`StoryView`](type/StoryView/README.md) | 3 | Story view date and reaction information |
| [`StoryViews`](type/StoryViews/README.md) | 1 | Aggregated view and reaction information of a story |
| [`SuggestedPost`](type/SuggestedPost/README.md) | 1 | Contains info about a suggested post |
| [`TextWithEntities`](type/TextWithEntities/README.md) | 1 | Styled text with message entities |
| [`Theme`](type/Theme/README.md) | 1 | Cloud theme |
| [`ThemeSettings`](type/ThemeSettings/README.md) | 1 | Theme settings |
| [`Timezone`](type/Timezone/README.md) | 1 | Timezone information |
| [`TodoCompletion`](type/TodoCompletion/README.md) | 1 | A completed todo list item |
| [`TodoItem`](type/TodoItem/README.md) | 1 | An item of a todo list |
| [`TodoList`](type/TodoList/README.md) | 1 | Represents a todo list |
| [`TonConnectManifest`](type/TonConnectManifest/README.md) | 1 |  |
| [`TonConnectNextEventId`](type/TonConnectNextEventId/README.md) | 1 |  |
| [`TonConnectRequest`](type/TonConnectRequest/README.md) | 1 |  |
| [`TonConnectSession`](type/TonConnectSession/README.md) | 1 |  |
| [`TopPeer`](type/TopPeer/README.md) | 1 | Top peer |
| [`TopPeerCategory`](type/TopPeerCategory/README.md) | 10 | Top peer category |
| [`TopPeerCategoryPeers`](type/TopPeerCategoryPeers/README.md) | 1 | Top peers by top peer category |
| [`True`](type/True/README.md) | 1 | See predefined identifiers |
| [`Update`](type/Update/README.md) | 176 | Object contains info on events occurred |
| [`Updates`](type/Updates/README.md) | 7 | Object which is perceived by the client without a call on its part when an event occurs |
| [`UrlAuthResult`](type/UrlAuthResult/README.md) | 3 | URL authorization result |
| [`User`](type/User/README.md) | 2 | Object defines a user |
| [`UserFull`](type/UserFull/README.md) | 1 | Object contains extended user info |
| [`Username`](type/Username/README.md) | 1 | Contains information about a username |
| [`UserProfilePhoto`](type/UserProfilePhoto/README.md) | 2 | Object contains info on the user's profile photo |
| [`UserStatus`](type/UserStatus/README.md) | 6 | User online status |
| [`UserWallet`](type/UserWallet/README.md) | 1 |  |
| [`VideoSize`](type/VideoSize/README.md) | 3 | Represents an animated video thumbnail |
| [`WalletOwnershipProof`](type/WalletOwnershipProof/README.md) | 1 |  |
| [`WalletState`](type/WalletState/README.md) | 2 |  |
| [`WalletTransaction`](type/WalletTransaction/README.md) | 1 |  |
| [`WalletTransactionPeer`](type/WalletTransactionPeer/README.md) | 6 |  |
| [`WalletUserAddress`](type/WalletUserAddress/README.md) | 1 |  |
| [`WallPaper`](type/WallPaper/README.md) | 2 | Object contains info on a wallpaper |
| [`WallPaperSettings`](type/WallPaperSettings/README.md) | 1 | Wallpaper rendering information |
| [`WebAuthorization`](type/WebAuthorization/README.md) | 1 | Web authorization |
| [`WebDocument`](type/WebDocument/README.md) | 2 | Remote document |
| [`WebDomainException`](type/WebDomainException/README.md) | 1 |  |
| [`WebPage`](type/WebPage/README.md) | 4 | Instant View webpage preview |
| [`WebPageAttribute`](type/WebPageAttribute/README.md) | 7 | Webpage attributes |
| [`WebViewMessageSent`](type/WebViewMessageSent/README.md) | 1 | Contains information about an inline message sent by a Web App on behalf of a user |
| [`WebViewResult`](type/WebViewResult/README.md) | 1 | Contains the webview URL with appropriate theme and user info parameters added |
| [`WidgetQueryType`](type/WidgetQueryType/README.md) | 3 |  |

## account

| Type | Constructors | Description |
| --- | --- | --- |
| [`account.AuthorizationForm`](type/account.AuthorizationForm/README.md) | 1 | Authorization form |
| [`account.Authorizations`](type/account.Authorizations/README.md) | 1 | Logged-in sessions |
| [`account.AutoDownloadSettings`](type/account.AutoDownloadSettings/README.md) | 1 | Media autodownload settings |
| [`account.AutoSaveSettings`](type/account.AutoSaveSettings/README.md) | 1 | Contains media autosave settings |
| [`account.BusinessChatLinks`](type/account.BusinessChatLinks/README.md) | 1 | Contains info about business chat deep links created by the current account |
| [`account.ChatThemes`](type/account.ChatThemes/README.md) | 2 | Available chat themes |
| [`account.ConnectedBots`](type/account.ConnectedBots/README.md) | 1 | Info about currently connected business bots |
| [`account.ContentSettings`](type/account.ContentSettings/README.md) | 1 | Sensitive content settings |
| [`account.EmailVerified`](type/account.EmailVerified/README.md) | 2 | Email verification status |
| [`account.EmojiStatuses`](type/account.EmojiStatuses/README.md) | 2 | A list of emoji statuses |
| [`account.PaidMessagesRevenue`](type/account.PaidMessagesRevenue/README.md) | 1 | Total number of non-refunded Telegram Stars a user has spent on sending us messages either directly or through a channel, see here for more info on p… |
| [`account.PasskeyRegistrationOptions`](type/account.PasskeyRegistrationOptions/README.md) | 1 | Passkey registration options, see here for more info on the full flow |
| [`account.Passkeys`](type/account.Passkeys/README.md) | 1 | List of passkeys associated to the current account |
| [`account.Password`](type/account.Password/README.md) | 1 | Configuration for two-factor authorization |
| [`account.PasswordInputSettings`](type/account.PasswordInputSettings/README.md) | 1 | Constructor for setting up a new 2FA SRP password |
| [`account.PasswordSettings`](type/account.PasswordSettings/README.md) | 1 | Private info associated to the password info (recovery email, telegram passport info &amp; so on) |
| [`account.PrivacyRules`](type/account.PrivacyRules/README.md) | 1 | Privacy rules |
| [`account.ResetPasswordResult`](type/account.ResetPasswordResult/README.md) | 3 | Result of an account.resetPassword request |
| [`account.ResolvedBusinessChatLinks`](type/account.ResolvedBusinessChatLinks/README.md) | 1 | Contains info about a single resolved business chat deep link |
| [`account.SavedMusicIds`](type/account.SavedMusicIds/README.md) | 2 | List of IDs of songs (document.ids) currently pinned on our profile, see here for more info |
| [`account.SavedRingtone`](type/account.SavedRingtone/README.md) | 2 | Contains information about a saved notification sound |
| [`account.SavedRingtones`](type/account.SavedRingtones/README.md) | 2 | Contains a list of saved notification sounds |
| [`account.SentEmailCode`](type/account.SentEmailCode/README.md) | 1 | The email code that was sent |
| [`account.Takeout`](type/account.Takeout/README.md) | 1 | Takeout info |
| [`account.Themes`](type/account.Themes/README.md) | 2 | Installed themes |
| [`account.TmpPassword`](type/account.TmpPassword/README.md) | 1 | Temporary password |
| [`account.WallPapers`](type/account.WallPapers/README.md) | 2 | Wallpapers |
| [`account.WebAuthorizations`](type/account.WebAuthorizations/README.md) | 1 | Web authorizations |
| [`account.WebBrowserSettings`](type/account.WebBrowserSettings/README.md) | 2 |  |

## aicompose

| Type | Constructors | Description |
| --- | --- | --- |
| [`aicompose.Tones`](type/aicompose.Tones/README.md) | 2 | The list of saved AI composer tones of the current user |

## auth

| Type | Constructors | Description |
| --- | --- | --- |
| [`auth.Authorization`](type/auth.Authorization/README.md) | 2 | Object contains info on user authorization |
| [`auth.CodeType`](type/auth.CodeType/README.md) | 5 | Type of verification code that will be sent next if you call the resendCode method |
| [`auth.ExportedAuthorization`](type/auth.ExportedAuthorization/README.md) | 1 | Exported authorization |
| [`auth.FirebasePnvIntent`](type/auth.FirebasePnvIntent/README.md) | 1 |  |
| [`auth.LoggedOut`](type/auth.LoggedOut/README.md) | 1 | Future auth token to be used on subsequent authorizations |
| [`auth.LoginToken`](type/auth.LoginToken/README.md) | 3 | Login token (for QR code login) |
| [`auth.PasskeyLoginOptions`](type/auth.PasskeyLoginOptions/README.md) | 1 | Passkey login options, see here for more info on the full flow |
| [`auth.PasswordRecovery`](type/auth.PasswordRecovery/README.md) | 1 | Recovery info of a 2FA password, only for accounts with a recovery email configured |
| [`auth.SentCode`](type/auth.SentCode/README.md) | 3 | Contains info on a confirmation code message sent via SMS, phone call or Telegram |
| [`auth.SentCodeType`](type/auth.SentCodeType/README.md) | 11 | Type of the verification code that was sent |

## bots

| Type | Constructors | Description |
| --- | --- | --- |
| [`bots.AccessSettings`](type/bots.AccessSettings/README.md) | 1 | Access restriction settings for a managed bot |
| [`bots.BotInfo`](type/bots.BotInfo/README.md) | 1 | Localized name, about text and description of a bot |
| [`bots.ExportedBotToken`](type/bots.ExportedBotToken/README.md) | 1 | The bot token of a managed bot, exported by the manager bot |
| [`bots.PopularAppBots`](type/bots.PopularAppBots/README.md) | 1 | Popular Main Mini Apps, to be used in the apps tab of global search |
| [`bots.PreviewInfo`](type/bots.PreviewInfo/README.md) | 1 | Contains info about Main Mini App previews, see here for more info |
| [`bots.RequestedButton`](type/bots.RequestedButton/README.md) | 1 | Contains the Mini App request ID generated when a bot prepares a peer request button, see here for more info |

## channels

| Type | Constructors | Description |
| --- | --- | --- |
| [`channels.AdminLogResults`](type/channels.AdminLogResults/README.md) | 1 | Admin log events |
| [`channels.ChannelParticipant`](type/channels.ChannelParticipant/README.md) | 1 | Channel participant |
| [`channels.ChannelParticipants`](type/channels.ChannelParticipants/README.md) | 2 | Channel/supergroup participants |
| [`channels.SendAsPeers`](type/channels.SendAsPeers/README.md) | 1 | A list of peers that can be used to send messages in a specific group |
| [`channels.SponsoredMessageReportResult`](type/channels.SponsoredMessageReportResult/README.md) | 3 | Status of the method call used to report a sponsored message |

## chatlists

| Type | Constructors | Description |
| --- | --- | --- |
| [`chatlists.ChatlistInvite`](type/chatlists.ChatlistInvite/README.md) | 2 | Info about a chat folder deep link |
| [`chatlists.ChatlistUpdates`](type/chatlists.ChatlistUpdates/README.md) | 1 | Updated info about a chat folder deep link |
| [`chatlists.ExportedChatlistInvite`](type/chatlists.ExportedChatlistInvite/README.md) | 1 | Exported chat folder deep link |
| [`chatlists.ExportedInvites`](type/chatlists.ExportedInvites/README.md) | 1 | A list of exported chat folder deep links |

## communities

| Type | Constructors | Description |
| --- | --- | --- |
| [`communities.ParticipantJoinedChats`](type/communities.ParticipantJoinedChats/README.md) | 1 |  |
| [`communities.PeerLinkRequests`](type/communities.PeerLinkRequests/README.md) | 1 |  |

## contacts

| Type | Constructors | Description |
| --- | --- | --- |
| [`contacts.Blocked`](type/contacts.Blocked/README.md) | 2 | Info on users from the current user's black list |
| [`contacts.ContactBirthdays`](type/contacts.ContactBirthdays/README.md) | 1 | Birthday information of our contacts |
| [`contacts.Contacts`](type/contacts.Contacts/README.md) | 2 | Info on the current user's contact list |
| [`contacts.Found`](type/contacts.Found/README.md) | 1 | Object contains info on users found by name substring and auxiliary data |
| [`contacts.ImportedContacts`](type/contacts.ImportedContacts/README.md) | 1 | Object contains info on successfully imported contacts |
| [`contacts.ResolvedPeer`](type/contacts.ResolvedPeer/README.md) | 1 | Peer returned after resolving a @username |
| [`contacts.SponsoredPeers`](type/contacts.SponsoredPeers/README.md) | 2 | A list of sponsored peers |
| [`contacts.TopPeers`](type/contacts.TopPeers/README.md) | 3 | Top peers |

## ephemeral

| Type | Constructors | Description |
| --- | --- | --- |
| [`ephemeral.WelcomeMessages`](type/ephemeral.WelcomeMessages/README.md) | 2 |  |

## fragment

| Type | Constructors | Description |
| --- | --- | --- |
| [`fragment.CollectibleInfo`](type/fragment.CollectibleInfo/README.md) | 1 | Info about a fragment collectible |

## help

| Type | Constructors | Description |
| --- | --- | --- |
| [`help.AppConfig`](type/help.AppConfig/README.md) | 2 | Contains various client configuration parameters |
| [`help.AppUpdate`](type/help.AppUpdate/README.md) | 2 | Contains info on app update availability |
| [`help.ConfigSimple`](type/help.ConfigSimple/README.md) | 1 |  |
| [`help.CountriesList`](type/help.CountriesList/README.md) | 2 | Name, ISO code, localized name and phone codes/patterns of all available countries |
| [`help.Country`](type/help.Country/README.md) | 1 | Name, ISO code, localized name and phone codes/patterns of a specific country |
| [`help.CountryCode`](type/help.CountryCode/README.md) | 1 | Country code and phone number pattern of a specific country |
| [`help.DeepLinkInfo`](type/help.DeepLinkInfo/README.md) | 2 | Contains information about an unsupported deep link |
| [`help.InviteText`](type/help.InviteText/README.md) | 1 | Object contains info on the text of a message with an invitation |
| [`help.PassportConfig`](type/help.PassportConfig/README.md) | 2 | Telegram passport configuration |
| [`help.PeerColorOption`](type/help.PeerColorOption/README.md) | 1 | Contains info about a color palette |
| [`help.PeerColors`](type/help.PeerColors/README.md) | 2 | Contains info about multiple color palettes |
| [`help.PeerColorSet`](type/help.PeerColorSet/README.md) | 2 | Contains info about a color palette |
| [`help.PremiumPromo`](type/help.PremiumPromo/README.md) | 1 | Telegram Premium promotion information |
| [`help.PromoData`](type/help.PromoData/README.md) | 2 | Info about pinned MTProxy or Public Service Announcement peers |
| [`help.RecentMeUrls`](type/help.RecentMeUrls/README.md) | 1 | Recent t.me URLs |
| [`help.Support`](type/help.Support/README.md) | 1 | Info about the support user, relevant to the current user |
| [`help.SupportName`](type/help.SupportName/README.md) | 1 | Get localized name for support user |
| [`help.TermsOfService`](type/help.TermsOfService/README.md) | 1 | Contains info about the latest telegram Terms Of Service |
| [`help.TermsOfServiceUpdate`](type/help.TermsOfServiceUpdate/README.md) | 2 | Update of Telegram's terms of service |
| [`help.TimezonesList`](type/help.TimezonesList/README.md) | 2 | Timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours |
| [`help.UserInfo`](type/help.UserInfo/README.md) | 2 | User info |

## messages

| Type | Constructors | Description |
| --- | --- | --- |
| [`messages.AffectedFoundMessages`](type/messages.AffectedFoundMessages/README.md) | 1 | Messages found and affected by changes |
| [`messages.AffectedHistory`](type/messages.AffectedHistory/README.md) | 1 | Object contains info on affected part of communication history with the user or in a chat |
| [`messages.AffectedMessages`](type/messages.AffectedMessages/README.md) | 1 | Messages affected by changes |
| [`messages.AllStickers`](type/messages.AllStickers/README.md) | 2 | All stickers |
| [`messages.ArchivedStickers`](type/messages.ArchivedStickers/README.md) | 1 | Archived stickers |
| [`messages.AvailableEffects`](type/messages.AvailableEffects/README.md) | 2 | Full list of usable animated message effects |
| [`messages.AvailableReactions`](type/messages.AvailableReactions/README.md) | 2 | Animations and metadata associated with message reactions |
| [`messages.BotApp`](type/messages.BotApp/README.md) | 1 | Contains information about a direct link Mini App |
| [`messages.BotCallbackAnswer`](type/messages.BotCallbackAnswer/README.md) | 1 | Callback answer of bot |
| [`messages.BotPreparedInlineMessage`](type/messages.BotPreparedInlineMessage/README.md) | 1 | Represents a prepared inline message saved by a bot, to be sent to the user via a web app |
| [`messages.BotResults`](type/messages.BotResults/README.md) | 1 | Result of a query to an inline bot |
| [`messages.BotWidgetQueryAnswer`](type/messages.BotWidgetQueryAnswer/README.md) | 1 |  |
| [`messages.ChatAdminsWithInvites`](type/messages.ChatAdminsWithInvites/README.md) | 1 | Info about chat invites generated by admins |
| [`messages.ChatFull`](type/messages.ChatFull/README.md) | 1 | Full info about a channel, supergroup, gigagroup or basic group |
| [`messages.ChatInviteImporters`](type/messages.ChatInviteImporters/README.md) | 1 | List of users that imported a chat invitation link |
| [`messages.ChatInviteJoinResult`](type/messages.ChatInviteJoinResult/README.md) | 2 |  |
| [`messages.Chats`](type/messages.Chats/README.md) | 2 | Object contains list of chats with auxiliary data |
| [`messages.CheckedHistoryImportPeer`](type/messages.CheckedHistoryImportPeer/README.md) | 1 | Contains a confirmation text to be shown to the user, upon importing chat history, click here for more info |
| [`messages.ComposedMessageWithAI`](type/messages.ComposedMessageWithAI/README.md) | 1 | Represents a message modified by AI |
| [`messages.ComposedRichMessageWithAI`](type/messages.ComposedRichMessageWithAI/README.md) | 1 |  |
| [`messages.DhConfig`](type/messages.DhConfig/README.md) | 2 | Contains Diffie-Hellman key generation protocol parameters |
| [`messages.DialogFilters`](type/messages.DialogFilters/README.md) | 1 | Folder information |
| [`messages.Dialogs`](type/messages.Dialogs/README.md) | 3 | Object contains a list of chats with messages and auxiliary data |
| [`messages.DiscussionMessage`](type/messages.DiscussionMessage/README.md) | 1 | Info about a message thread |
| [`messages.EmojiGameInfo`](type/messages.EmojiGameInfo/README.md) | 2 | Dice game information |
| [`messages.EmojiGameOutcome`](type/messages.EmojiGameOutcome/README.md) | 1 | Dice game outcome |
| [`messages.EmojiGroups`](type/messages.EmojiGroups/README.md) | 2 | Represents a list of emoji categories |
| [`messages.ExportedChatInvite`](type/messages.ExportedChatInvite/README.md) | 2 | Contains info about a chat invite, and eventually a pointer to the newest chat invite |
| [`messages.ExportedChatInvites`](type/messages.ExportedChatInvites/README.md) | 1 | Info about chat invites exported by a certain admin |
| [`messages.FavedStickers`](type/messages.FavedStickers/README.md) | 2 | Favorited stickers |
| [`messages.FeaturedStickers`](type/messages.FeaturedStickers/README.md) | 2 | Featured stickers |
| [`messages.ForumTopics`](type/messages.ForumTopics/README.md) | 1 | Contains information about multiple forum topics |
| [`messages.FoundStickers`](type/messages.FoundStickers/README.md) | 2 | Found stickers |
| [`messages.FoundStickerSets`](type/messages.FoundStickerSets/README.md) | 2 | Found stickersets |
| [`messages.HighScores`](type/messages.HighScores/README.md) | 1 | High scores (in games) |
| [`messages.HistoryImport`](type/messages.HistoryImport/README.md) | 1 | Identifier of a history import session, click here for more info |
| [`messages.HistoryImportParsed`](type/messages.HistoryImportParsed/README.md) | 1 | Contains information about a chat export file, generated by a foreign chat app |
| [`messages.InactiveChats`](type/messages.InactiveChats/README.md) | 1 | Inactive chat list |
| [`messages.InvitedUsers`](type/messages.InvitedUsers/README.md) | 1 | Contains info about successfully or unsuccessfully invited users |
| [`messages.MessageEditData`](type/messages.MessageEditData/README.md) | 1 | Message edit data for media |
| [`messages.MessageReactionsList`](type/messages.MessageReactionsList/README.md) | 1 | List of peers that reacted to a specific message |
| [`messages.Messages`](type/messages.Messages/README.md) | 4 | Object contains information on list of messages with auxiliary data |
| [`messages.MessageViews`](type/messages.MessageViews/README.md) | 1 | View, forward counter + info about replies |
| [`messages.MyStickers`](type/messages.MyStickers/README.md) | 1 | The list of stickersets owned by the current account |
| [`messages.PeerDialogs`](type/messages.PeerDialogs/README.md) | 1 | List of dialogs |
| [`messages.PeerSettings`](type/messages.PeerSettings/README.md) | 1 | Peer settings |
| [`messages.PreparedInlineMessage`](type/messages.PreparedInlineMessage/README.md) | 1 | Represents a prepared inline message received via a bot's mini app, that can be sent to some chats |
| [`messages.QuickReplies`](type/messages.QuickReplies/README.md) | 2 | Info about quick reply shortcuts |
| [`messages.Reactions`](type/messages.Reactions/README.md) | 2 | A set of message reactions |
| [`messages.RecentStickers`](type/messages.RecentStickers/README.md) | 2 | Recent stickers |
| [`messages.SavedDialogs`](type/messages.SavedDialogs/README.md) | 3 | Represents some saved message dialogs |
| [`messages.SavedGifs`](type/messages.SavedGifs/README.md) | 2 | Saved GIFs |
| [`messages.SavedReactionTags`](type/messages.SavedReactionTags/README.md) | 2 | List of reaction tag names assigned by the user |
| [`messages.SearchCounter`](type/messages.SearchCounter/README.md) | 1 | Number of results that would be returned by a search |
| [`messages.SearchResultsCalendar`](type/messages.SearchResultsCalendar/README.md) | 1 | Information about found messages sent on a specific day |
| [`messages.SearchResultsPositions`](type/messages.SearchResultsPositions/README.md) | 1 | Information about sparse positions of messages |
| [`messages.SentEncryptedMessage`](type/messages.SentEncryptedMessage/README.md) | 2 | Contains info on message sent to an encrypted chat |
| [`messages.SponsoredMessages`](type/messages.SponsoredMessages/README.md) | 2 | A set of sponsored messages associated with a channel |
| [`messages.Stickers`](type/messages.Stickers/README.md) | 2 | Stickers |
| [`messages.StickerSet`](type/messages.StickerSet/README.md) | 2 | Stickerset |
| [`messages.StickerSetInstallResult`](type/messages.StickerSetInstallResult/README.md) | 2 | Result of stickerset installation process |
| [`messages.TranscribedAudio`](type/messages.TranscribedAudio/README.md) | 1 | Transcribed text from a voice message |
| [`messages.TranslatedRichMessage`](type/messages.TranslatedRichMessage/README.md) | 1 |  |
| [`messages.TranslatedText`](type/messages.TranslatedText/README.md) | 1 | Translated text with entities |
| [`messages.VotesList`](type/messages.VotesList/README.md) | 1 | How users voted in a poll |
| [`messages.WebPage`](type/messages.WebPage/README.md) | 1 | Contains an instant view webpage |
| [`messages.WebPagePreview`](type/messages.WebPagePreview/README.md) | 1 | Represents a webpage preview |
| [`messages.WidgetPublicData`](type/messages.WidgetPublicData/README.md) | 2 |  |

## mtproto

| Type | Constructors | Description |
| --- | --- | --- |
| [`AccessPointRule`](type/AccessPointRule/README.md) | 1 |  |
| [`BadMsgNotification`](type/BadMsgNotification/README.md) | 2 |  |
| [`BindAuthKeyInner`](type/BindAuthKeyInner/README.md) | 1 |  |
| [`Client_DH_Inner_Data`](type/Client_DH_Inner_Data/README.md) | 1 |  |
| [`DestroyAuthKeyRes`](type/DestroyAuthKeyRes/README.md) | 3 |  |
| [`DestroySessionRes`](type/DestroySessionRes/README.md) | 2 |  |
| [`FutureSalt`](type/FutureSalt/README.md) | 1 |  |
| [`FutureSalts`](type/FutureSalts/README.md) | 1 |  |
| [`HttpWait`](type/HttpWait/README.md) | 1 |  |
| [`IpPort`](type/IpPort/README.md) | 2 |  |
| [`MsgDetailedInfo`](type/MsgDetailedInfo/README.md) | 2 |  |
| [`MsgResendReq`](type/MsgResendReq/README.md) | 1 |  |
| [`MsgsAck`](type/MsgsAck/README.md) | 1 |  |
| [`MsgsAllInfo`](type/MsgsAllInfo/README.md) | 1 |  |
| [`MsgsStateInfo`](type/MsgsStateInfo/README.md) | 1 |  |
| [`MsgsStateReq`](type/MsgsStateReq/README.md) | 1 |  |
| [`NewSession`](type/NewSession/README.md) | 1 |  |
| [`P_Q_inner_data`](type/P_Q_inner_data/README.md) | 4 |  |
| [`Pong`](type/Pong/README.md) | 1 |  |
| [`ResPQ`](type/ResPQ/README.md) | 1 |  |
| [`RpcDropAnswer`](type/RpcDropAnswer/README.md) | 3 |  |
| [`Server_DH_inner_data`](type/Server_DH_inner_data/README.md) | 1 |  |
| [`Server_DH_Params`](type/Server_DH_Params/README.md) | 2 |  |
| [`Set_client_DH_params_answer`](type/Set_client_DH_params_answer/README.md) | 3 |  |

## payments

| Type | Constructors | Description |
| --- | --- | --- |
| [`payments.BankCardData`](type/payments.BankCardData/README.md) | 1 | Credit card info, provided by the card's bank(s) |
| [`payments.CheckCanSendGiftResult`](type/payments.CheckCanSendGiftResult/README.md) | 2 | Specifies if a gift can or cannot be sent |
| [`payments.CheckedGiftCode`](type/payments.CheckedGiftCode/README.md) | 1 | Info about a Telegram Premium Giftcode |
| [`payments.ConnectedStarRefBots`](type/payments.ConnectedStarRefBots/README.md) | 1 | Active affiliations |
| [`payments.CurrencyRates`](type/payments.CurrencyRates/README.md) | 1 |  |
| [`payments.ExportedInvoice`](type/payments.ExportedInvoice/README.md) | 1 | Exported invoice |
| [`payments.GiveawayInfo`](type/payments.GiveawayInfo/README.md) | 2 | Info about a Telegram Premium Giveaway |
| [`payments.PaymentForm`](type/payments.PaymentForm/README.md) | 3 | Payment form |
| [`payments.PaymentReceipt`](type/payments.PaymentReceipt/README.md) | 2 | Payment receipt |
| [`payments.PaymentResult`](type/payments.PaymentResult/README.md) | 2 | Payment result |
| [`payments.ResaleStarGifts`](type/payments.ResaleStarGifts/README.md) | 1 | List of gifts currently on resale |
| [`payments.SavedInfo`](type/payments.SavedInfo/README.md) | 1 | Saved payment info |
| [`payments.SavedStarGifts`](type/payments.SavedStarGifts/README.md) | 1 | Represents a list of gifts |
| [`payments.StarGiftActiveAuctions`](type/payments.StarGiftActiveAuctions/README.md) | 2 | List of currently active gift auctions where the user has placed a bid, or an indication that the locally cached list hasn't changed |
| [`payments.StarGiftAuctionAcquiredGifts`](type/payments.StarGiftAuctionAcquiredGifts/README.md) | 1 | Describes all the gifts that the current user won in an auction |
| [`payments.StarGiftAuctionState`](type/payments.StarGiftAuctionState/README.md) | 1 | Describes a collectible gift auction |
| [`payments.StarGiftCollections`](type/payments.StarGiftCollections/README.md) | 2 | Represents a list of star gift collections |
| [`payments.StarGiftDepositPayload`](type/payments.StarGiftDepositPayload/README.md) | 1 |  |
| [`payments.StarGifts`](type/payments.StarGifts/README.md) | 2 | Available gifts |
| [`payments.StarGiftUpgradeAttributes`](type/payments.StarGiftUpgradeAttributes/README.md) | 1 | List of just the collectible attributes that may appear for a gift type once it's upgraded to a collectible gift |
| [`payments.StarGiftUpgradePreview`](type/payments.StarGiftUpgradePreview/README.md) | 1 | A preview of the possible attributes (chosen randomly) a gift can receive after upgrading it to a collectible gift , see here for more info |
| [`payments.StarGiftWithdrawalUrl`](type/payments.StarGiftWithdrawalUrl/README.md) | 1 | A URL that can be used to import the exported NFT on Fragment |
| [`payments.StarsRevenueAdsAccountUrl`](type/payments.StarsRevenueAdsAccountUrl/README.md) | 1 | Contains a URL leading to a page where the user will be able to place ads for the channel/bot, paying using Telegram Stars |
| [`payments.StarsRevenueStats`](type/payments.StarsRevenueStats/README.md) | 1 | Star revenue statistics, see here for more info |
| [`payments.StarsRevenueWithdrawalUrl`](type/payments.StarsRevenueWithdrawalUrl/README.md) | 1 | Contains the URL to use to withdraw Telegram Star revenue |
| [`payments.StarsStatus`](type/payments.StarsStatus/README.md) | 1 | Info about the current Telegram Star subscriptions, balance and transaction history |
| [`payments.SuggestedStarRefBots`](type/payments.SuggestedStarRefBots/README.md) | 1 | A list of suggested mini apps with available affiliate programs |
| [`payments.UniqueStarGift`](type/payments.UniqueStarGift/README.md) | 1 | Represents a collectible gift |
| [`payments.UniqueStarGiftValueInfo`](type/payments.UniqueStarGiftValueInfo/README.md) | 1 | Information about the value of a collectible gift |
| [`payments.ValidatedRequestedInfo`](type/payments.ValidatedRequestedInfo/README.md) | 1 | Validated requested info |

## phone

| Type | Constructors | Description |
| --- | --- | --- |
| [`phone.ExportedGroupCallInvite`](type/phone.ExportedGroupCallInvite/README.md) | 1 | An exported group call invitation |
| [`phone.GroupCall`](type/phone.GroupCall/README.md) | 1 | Contains info about a group call, and partial info about its participants |
| [`phone.GroupCallStars`](type/phone.GroupCallStars/README.md) | 1 | Contains a live story's total donations and top donors, see paid live story donations |
| [`phone.GroupCallStreamChannels`](type/phone.GroupCallStreamChannels/README.md) | 1 | Info about RTMP streams in a group call or livestream |
| [`phone.GroupCallStreamRtmpUrl`](type/phone.GroupCallStreamRtmpUrl/README.md) | 1 | RTMP URL and stream key to be used in streaming software |
| [`phone.GroupParticipants`](type/phone.GroupParticipants/README.md) | 1 | Info about the participants of a group call or livestream |
| [`phone.JoinAsPeers`](type/phone.JoinAsPeers/README.md) | 1 | A list of peers that can be used to join a group call, presenting yourself as a specific user/channel |
| [`phone.PhoneCall`](type/phone.PhoneCall/README.md) | 1 | Phone call |

## photos

| Type | Constructors | Description |
| --- | --- | --- |
| [`photos.Photo`](type/photos.Photo/README.md) | 1 | Photo with auxiliary data |
| [`photos.Photos`](type/photos.Photos/README.md) | 2 | Object contains list of photos with auxiliary data |

## premium

| Type | Constructors | Description |
| --- | --- | --- |
| [`premium.BoostsList`](type/premium.BoostsList/README.md) | 1 | List of boosts that were applied to a peer by multiple users |
| [`premium.BoostsStatus`](type/premium.BoostsStatus/README.md) | 1 | Contains info about the current boost status of a peer |
| [`premium.MyBoosts`](type/premium.MyBoosts/README.md) | 1 | A list of peers we are currently boosting, and how many boost slots we have left |

## secret

| Type | Constructors | Description |
| --- | --- | --- |
| [`secret.DecryptedMessage`](type/secret.DecryptedMessage/README.md) | 2 |  |
| [`secret.DecryptedMessageAction`](type/secret.DecryptedMessageAction/README.md) | 13 |  |
| [`secret.DecryptedMessageLayer`](type/secret.DecryptedMessageLayer/README.md) | 1 |  |
| [`secret.DecryptedMessageMedia`](type/secret.DecryptedMessageMedia/README.md) | 10 |  |
| [`secret.DocumentAttribute`](type/secret.DocumentAttribute/README.md) | 6 |  |
| [`secret.FileLocation`](type/secret.FileLocation/README.md) | 2 |  |
| [`secret.InputStickerSet`](type/secret.InputStickerSet/README.md) | 2 |  |
| [`secret.MessageEntity`](type/secret.MessageEntity/README.md) | 16 |  |
| [`secret.PhotoSize`](type/secret.PhotoSize/README.md) | 3 |  |
| [`secret.SendMessageAction`](type/secret.SendMessageAction/README.md) | 12 |  |

## smsjobs

| Type | Constructors | Description |
| --- | --- | --- |
| [`smsjobs.EligibilityToJoin`](type/smsjobs.EligibilityToJoin/README.md) | 1 | SMS jobs eligibility |
| [`smsjobs.Status`](type/smsjobs.Status/README.md) | 1 | Status |

## stats

| Type | Constructors | Description |
| --- | --- | --- |
| [`stats.BroadcastStats`](type/stats.BroadcastStats/README.md) | 1 | Channel statistics |
| [`stats.MegagroupStats`](type/stats.MegagroupStats/README.md) | 1 | Supergroup statistics |
| [`stats.MessageStats`](type/stats.MessageStats/README.md) | 1 | Message statistics |
| [`stats.PollStats`](type/stats.PollStats/README.md) | 1 | Statistics for a poll sent in a message |
| [`stats.PublicForwards`](type/stats.PublicForwards/README.md) | 1 | Contains info about the forwards of a story as a message to public chats and reposts by public channels |
| [`stats.StoryStats`](type/stats.StoryStats/README.md) | 1 | Contains statistics about a story |

## stickers

| Type | Constructors | Description |
| --- | --- | --- |
| [`stickers.SuggestedShortName`](type/stickers.SuggestedShortName/README.md) | 1 | A suggested short name for the specified stickerpack |

## storage

| Type | Constructors | Description |
| --- | --- | --- |
| [`storage.FileType`](type/storage.FileType/README.md) | 10 | Object describes the file type |

## stories

| Type | Constructors | Description |
| --- | --- | --- |
| [`stories.Albums`](type/stories.Albums/README.md) | 2 | Represents a list of story albums |
| [`stories.AllStories`](type/stories.AllStories/README.md) | 2 | Full list of active (or active and hidden) stories |
| [`stories.CanSendStoryCount`](type/stories.CanSendStoryCount/README.md) | 1 | Contains the number of available active story slots (equal to the value of the story\_expiring\_limit\_\* client configuration parameter minus the number… |
| [`stories.FoundStories`](type/stories.FoundStories/README.md) | 1 | Stories found using global story search |
| [`stories.PeerStories`](type/stories.PeerStories/README.md) | 1 | Active story list of a specific peer |
| [`stories.Stories`](type/stories.Stories/README.md) | 1 | List of stories |
| [`stories.StoryReactionsList`](type/stories.StoryReactionsList/README.md) | 1 | List of peers that reacted to a specific story |
| [`stories.StoryViews`](type/stories.StoryViews/README.md) | 1 | Reaction and view counters for a list of stories |
| [`stories.StoryViewsList`](type/stories.StoryViewsList/README.md) | 1 | Reaction and view counters for a story |

## toncenter

| Type | Constructors | Description |
| --- | --- | --- |
| [`toncenter.ApiResponse`](type/toncenter.ApiResponse/README.md) | 1 |  |
| [`toncenter.StreamingUrl`](type/toncenter.StreamingUrl/README.md) | 1 |  |

## updates

| Type | Constructors | Description |
| --- | --- | --- |
| [`updates.ChannelDifference`](type/updates.ChannelDifference/README.md) | 3 | Contains the difference (new messages) between our local channel state and the remote state |
| [`updates.Difference`](type/updates.Difference/README.md) | 4 | Occurred changes |
| [`updates.State`](type/updates.State/README.md) | 1 | Object contains info on state for further updates |

## upload

| Type | Constructors | Description |
| --- | --- | --- |
| [`upload.CdnFile`](type/upload.CdnFile/README.md) | 2 | Represents the download status of a CDN file |
| [`upload.File`](type/upload.File/README.md) | 2 | Contains info on file |
| [`upload.WebFile`](type/upload.WebFile/README.md) | 1 | Remote file |

## users

| Type | Constructors | Description |
| --- | --- | --- |
| [`users.SavedMusic`](type/users.SavedMusic/README.md) | 2 | List of songs (document.ids) currently pinned on a user's profile, see here for more info |
| [`users.UserFull`](type/users.UserFull/README.md) | 1 | Full user information, with attached context peers for reactions |
| [`users.Users`](type/users.Users/README.md) | 2 | Describes a list of users (or bots) |

## wallet

| Type | Constructors | Description |
| --- | --- | --- |
| [`wallet.Card`](type/wallet.Card/README.md) | 1 |  |
| [`wallet.CardSticker`](type/wallet.CardSticker/README.md) | 1 |  |
| [`wallet.EncryptedSecretPhrasePart`](type/wallet.EncryptedSecretPhrasePart/README.md) | 1 |  |
| [`wallet.ExistingBalance`](type/wallet.ExistingBalance/README.md) | 1 |  |
| [`wallet.HolderDc`](type/wallet.HolderDc/README.md) | 1 |  |
| [`wallet.NftAttribute`](type/wallet.NftAttribute/README.md) | 1 |  |
| [`wallet.NftItem`](type/wallet.NftItem/README.md) | 1 |  |
| [`wallet.NftItems`](type/wallet.NftItems/README.md) | 1 |  |
| [`wallet.ProofChallenge`](type/wallet.ProofChallenge/README.md) | 1 |  |
| [`wallet.SecretPhraseParts`](type/wallet.SecretPhraseParts/README.md) | 1 |  |
| [`wallet.TonConnectChallenge`](type/wallet.TonConnectChallenge/README.md) | 1 |  |
| [`wallet.TonConnectPending`](type/wallet.TonConnectPending/README.md) | 1 |  |
| [`wallet.TonConnectSessions`](type/wallet.TonConnectSessions/README.md) | 1 |  |
| [`wallet.Transactions`](type/wallet.Transactions/README.md) | 1 |  |
| [`wallet.UserAddresses`](type/wallet.UserAddresses/README.md) | 1 |  |
