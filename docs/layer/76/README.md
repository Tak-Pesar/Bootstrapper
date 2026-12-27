[Overview](../../README.md) / [Layers](../../layers.md) / Layer 76

# Layer 76

Compared with layer 75

* Date : 2018-03-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/56fece62166a37d540bc92d7ecc4af1c63d67cb5/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 75](../../layer/75/README.md)
* Next : [Layer 77](../../layer/77/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/76/](https://tl.liveproto.dev/layer/76/)

## Methods `+8 ~10 -7`

### Added 8

```diff
+ account.getWebAuthorizations#182e6d6f = account.WebAuthorizations;
+ account.resetWebAuthorization#2d01b9ef hash:long = Bool;
+ account.resetWebAuthorizations#682d2594 = Bool;
+ messages.getStickers#85cb5182 flags:# exclude_featured:flags.0?true emoticon:string hash:string = messages.Stickers;
+ messages.report#bd82b658 peer:InputPeer id:Vector<int> reason:ReportReason = Bool;
+ messages.searchStickerSets#c2b7d08b flags:# exclude_featured:flags.0?true q:string hash:int = messages.FoundStickerSets;
+ req_pq_multi#be7e8ef1 nonce:int128 = ResPQ;
+ upload.getFileHashes#c7025931 location:InputFileLocation offset:int = Vector<FileHash>;
```

[`account.getWebAuthorizations`](../../method/account.getWebAuthorizations/README.md) , [`account.resetWebAuthorization`](../../method/account.resetWebAuthorization/README.md) , [`account.resetWebAuthorizations`](../../method/account.resetWebAuthorizations/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.report`](../../method/messages.report/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md) , [`req_pq_multi`](../../method/req_pq_multi/README.md) , [`upload.getFileHashes`](../../method/upload.getFileHashes/README.md)

### Changed 10

```diff
- account.registerDevice#1389cc token_type:int token:string app_sandbox:Bool other_uids:Vector<int> = Bool;
+ account.registerDevice#5cbea590 token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<int> = Bool;
- channels.getMessages#93d7b347 channel:InputChannel id:Vector<int> = messages.Messages;
+ channels.getMessages#ad8c9a23 channel:InputChannel id:Vector<InputMessage> = messages.Messages;
- messages.getDialogs#5c0fae2 flags:# exclude_pinned:flags.0?true feed_id:flags.1?int offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
+ messages.getDialogs#191ba9c5 flags:# exclude_pinned:flags.0?true offset_date:int offset_id:int offset_peer:InputPeer limit:int = messages.Dialogs;
- messages.getMessages#4222fa74 id:Vector<int> = messages.Messages;
+ messages.getMessages#63c66506 id:Vector<InputMessage> = messages.Messages;
- messages.getRecentLocations#249431e2 peer:InputPeer limit:int = messages.Messages;
+ messages.getRecentLocations#bbc45b09 peer:InputPeer limit:int hash:int = messages.Messages;
- messages.getWebPagePreview#25223e24 message:string = MessageMedia;
+ messages.getWebPagePreview#8b68b0cc flags:# message:string entities:flags.3?Vector<MessageEntity> = MessageMedia;
- messages.search#39e9ea0 flags:# peer:InputPeer q:string from_id:flags.0?InputUser filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
+ messages.search#8614ef68 flags:# peer:InputPeer q:string from_id:flags.0?InputUser filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:int = messages.Messages;
- messages.sendMedia#c8f16791 flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia random_id:long reply_markup:flags.2?ReplyMarkup = Updates;
+ messages.sendMedia#b8d1262b flags:# silent:flags.5?true background:flags.6?true clear_draft:flags.7?true peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia message:string random_id:long reply_markup:flags.2?ReplyMarkup entities:flags.3?Vector<MessageEntity> = Updates;
- upload.getCdnFileHashes#f715c87b file_token:bytes offset:int = Vector<CdnFileHash>;
+ upload.getCdnFileHashes#4da54231 file_token:bytes offset:int = Vector<FileHash>;
- upload.reuploadCdnFile#1af91c09 file_token:bytes request_token:bytes = Vector<CdnFileHash>;
+ upload.reuploadCdnFile#9b2754a8 file_token:bytes request_token:bytes = Vector<FileHash>;
```

[`account.registerDevice`](../../method/account.registerDevice/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getRecentLocations`](../../method/messages.getRecentLocations/README.md) , [`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md) , [`messages.search`](../../method/messages.search/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`upload.getCdnFileHashes`](../../method/upload.getCdnFileHashes/README.md) , [`upload.reuploadCdnFile`](../../method/upload.reuploadCdnFile/README.md)

### Removed 7

```diff
- channels.changeFeedBroadcast#2528871e flags:# channel:InputChannel feed_id:flags.0?int = Bool;
- channels.getFeed#18117df2 flags:# offset_to_max_read:flags.3?true feed_id:int offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition sources_hash:int hash:int = messages.FeedMessages;
- channels.getFeedSources#d8ce236e flags:# feed_id:flags.0?int hash:int = channels.FeedSources;
- channels.readFeed#9c3011d feed_id:int max_position:FeedPosition = Updates;
- channels.searchFeed#88325369 feed_id:int q:string offset_date:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
- channels.setFeedBroadcasts#7e91b8f2 feed_id:int channels:Vector<InputChannel> also_newly_joined:Bool = Bool;
- messages.forwardMessage#33963bf9 peer:InputPeer id:int random_id:long = Updates;
```

## Constructors `+12 ~19 -13`

### Added 12

```diff
+ account.webAuthorizations#ed56c9fc authorizations:Vector<WebAuthorization> users:Vector<User> = account.WebAuthorizations;
+ fileHash#6242c773 offset:int limit:int hash:bytes = FileHash;
+ inputMessageID#a676a322 id:int = InputMessage;
+ inputMessagePinned#86872538 = InputMessage;
+ inputMessageReplyTo#bad88395 id:int = InputMessage;
+ messageActionBotAllowed#abe9affe domain:string = MessageAction;
+ messageEntityCashtag#4c4e743f offset:int length:int = MessageEntity;
+ messageEntityPhone#9b69e34b offset:int length:int = MessageEntity;
+ messages.foundStickerSets#5108d648 hash:int sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
+ messages.foundStickerSetsNotModified#d54b65d = messages.FoundStickerSets;
+ webAuthorization#cac943f2 hash:long bot_id:int domain:string browser:string platform:string date_created:int date_active:int ip:string region:string = WebAuthorization;
+ webDocumentNoProxy#f9c8bcc6 url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

[`account.webAuthorizations`](../../constructor/account.webAuthorizations/README.md) , [`fileHash`](../../constructor/fileHash/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) , [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`messageActionBotAllowed`](../../constructor/messageActionBotAllowed/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`webAuthorization`](../../constructor/webAuthorization/README.md) , [`webDocumentNoProxy`](../../constructor/webDocumentNoProxy/README.md)

### Changed 19

```diff
- botInlineMessageMediaAuto#a74b15b flags:# caption:string reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ botInlineMessageMediaAuto#764cf810 flags:# message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
- botInlineResult#9bebaeb9 flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb_url:flags.4?string content_url:flags.5?string content_type:flags.5?string w:flags.6?int h:flags.6?int duration:flags.7?int send_message:BotInlineMessage = BotInlineResult;
+ botInlineResult#11965f3a flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?WebDocument content:flags.5?WebDocument send_message:BotInlineMessage = BotInlineResult;
- channel#c88974ac flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int feed_id:flags.18?int = Chat;
+ channel#450b7115 flags:# creator:flags.0?true left:flags.2?true editor:flags.3?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true democracy:flags.10?true signatures:flags.11?true min:flags.12?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChannelAdminRights banned_rights:flags.15?ChannelBannedRights participants_count:flags.17?int = Chat;
- config#9c840964 flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int disabled_features:Vector<DisabledFeature> = Config;
+ config#86b5778e flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int = Config;
- documentAttributeVideo#ef02ce6 flags:# round_message:flags.0?true duration:int w:int h:int = DocumentAttribute;
+ documentAttributeVideo#ef02ce6 flags:# round_message:flags.0?true supports_streaming:flags.1?true duration:int w:int h:int = DocumentAttribute;
- inputBotInlineMessageMediaAuto#292fed13 flags:# caption:string reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ inputBotInlineMessageMediaAuto#3380c786 flags:# message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
- inputBotInlineResult#2cbbe15a flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb_url:flags.4?string content_url:flags.5?string content_type:flags.5?string w:flags.6?int h:flags.6?int duration:flags.7?int send_message:InputBotInlineMessage = InputBotInlineResult;
+ inputBotInlineResult#88bf9319 flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?InputWebDocument content:flags.5?InputWebDocument send_message:InputBotInlineMessage = InputBotInlineResult;
- inputMediaDocument#5acb668e flags:# id:InputDocument caption:string ttl_seconds:flags.0?int = InputMedia;
+ inputMediaDocument#23ab23d2 flags:# id:InputDocument ttl_seconds:flags.0?int = InputMedia;
- inputMediaDocumentExternal#b6f74335 flags:# url:string caption:string ttl_seconds:flags.0?int = InputMedia;
+ inputMediaDocumentExternal#fb52dc99 flags:# url:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaPhoto#81fa373a flags:# id:InputPhoto caption:string ttl_seconds:flags.0?int = InputMedia;
+ inputMediaPhoto#b3ba0635 flags:# id:InputPhoto ttl_seconds:flags.0?int = InputMedia;
- inputMediaPhotoExternal#922aec1 flags:# url:string caption:string ttl_seconds:flags.0?int = InputMedia;
+ inputMediaPhotoExternal#e5bbfe1a flags:# url:string ttl_seconds:flags.0?int = InputMedia;
- inputMediaUploadedDocument#e39621fd flags:# nosound_video:flags.3?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
+ inputMediaUploadedDocument#5b38c6c1 flags:# nosound_video:flags.3?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
- inputMediaUploadedPhoto#2f37e231 flags:# file:InputFile caption:string stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
+ inputMediaUploadedPhoto#1e287d04 flags:# file:InputFile stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int = InputMedia;
- inputSingleMedia#5eaa7809 media:InputMedia random_id:long = InputSingleMedia;
+ inputSingleMedia#1cc6e91f flags:# media:InputMedia random_id:long message:string entities:flags.0?Vector<MessageEntity> = InputSingleMedia;
- messageMediaDocument#7c4414d3 flags:# document:flags.0?Document caption:flags.1?string ttl_seconds:flags.2?int = MessageMedia;
+ messageMediaDocument#9cb070d7 flags:# document:flags.0?Document ttl_seconds:flags.2?int = MessageMedia;
- messageMediaPhoto#b5223b0f flags:# photo:flags.0?Photo caption:flags.1?string ttl_seconds:flags.2?int = MessageMedia;
+ messageMediaPhoto#695150d7 flags:# photo:flags.0?Photo ttl_seconds:flags.2?int = MessageMedia;
- messages.recentStickers#5ce20970 hash:int stickers:Vector<Document> = messages.RecentStickers;
+ messages.recentStickers#22f3afb3 hash:int packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
- stickerSet#cd303b41 flags:# installed:flags.0?true archived:flags.1?true official:flags.2?true masks:flags.3?true id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
+ stickerSet#5585a139 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
- upload.fileCdnRedirect#ea52fe5a dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes cdn_file_hashes:Vector<CdnFileHash> = upload.File;
+ upload.fileCdnRedirect#f18cda44 dc_id:int file_token:bytes encryption_key:bytes encryption_iv:bytes file_hashes:Vector<FileHash> = upload.File;
```

[`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`channel`](../../constructor/channel/README.md) , [`config`](../../constructor/config/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputSingleMedia`](../../constructor/inputSingleMedia/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`upload.fileCdnRedirect`](../../constructor/upload.fileCdnRedirect/README.md)

### Removed 13

```diff
- cdnFileHash#77eec38f offset:int limit:int hash:bytes = CdnFileHash;
- channels.feedSources#8e8bca3d flags:# newly_joined_feed:flags.0?int feeds:Vector<FeedBroadcasts> chats:Vector<Chat> users:Vector<User> = channels.FeedSources;
- channels.feedSourcesNotModified#88b12a17 = channels.FeedSources;
- dialogFeed#36086d42 flags:# pinned:flags.2?true peer:Peer top_message:int feed_id:int feed_other_channels:Vector<int> read_max_position:flags.3?FeedPosition unread_count:int unread_muted_count:int = Dialog;
- dialogPeerFeed#da429411 feed_id:int = DialogPeer;
- disabledFeature#ae636f24 feature:string description:string = DisabledFeature;
- feedBroadcasts#4f4feaf1 feed_id:int channels:Vector<int> = FeedBroadcasts;
- feedBroadcastsUngrouped#9a687cba channels:Vector<int> = FeedBroadcasts;
- feedPosition#5059dc73 date:int peer:Peer id:int = FeedPosition;
- inputDialogPeerFeed#2c38b8cf feed_id:int = InputDialogPeer;
- messages.feedMessages#55c3a1b1 flags:# max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.FeedMessages;
- messages.feedMessagesNotModified#4678d0cf = messages.FeedMessages;
- updateReadFeed#994852a9 feed_id:int max_position:FeedPosition = Update;
```

## Types `+5 -6`

### Added 5

[`account.WebAuthorizations`](../../type/account.WebAuthorizations/README.md) , [`FileHash`](../../type/FileHash/README.md) , [`InputMessage`](../../type/InputMessage/README.md) , [`messages.FoundStickerSets`](../../type/messages.FoundStickerSets/README.md) , [`WebAuthorization`](../../type/WebAuthorization/README.md)

### Removed 6

`CdnFileHash` , `channels.FeedSources` , `DisabledFeature` , `FeedBroadcasts` , `FeedPosition` , `messages.FeedMessages`
