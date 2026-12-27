[Overview](../../README.md) / [Layers](../../layers.md) / Layer 185

# Layer 185

Compared with layer 184

* Date : 2024-07-31
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5c797d1f316f7e9cca5a3a18f7b9712b22c9df3f/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 184](../../layer/184/README.md)
* Next : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/185/](https://tl.liveproto.dev/layer/185/)

## Methods `+9 ~1`

### Added 9

```diff
+ bots.addPreviewMedia#17aeb75a bot:InputUser lang_code:string media:InputMedia = BotPreviewMedia;
+ bots.deletePreviewMedia#2d0135b3 bot:InputUser lang_code:string media:Vector<InputMedia> = Bool;
+ bots.editPreviewMedia#8525606f bot:InputUser lang_code:string media:InputMedia new_media:InputMedia = BotPreviewMedia;
+ bots.getPopularAppBots#c2510192 offset:string limit:int = bots.PopularAppBots;
+ bots.getPreviewInfo#423ab3ad bot:InputUser lang_code:string = bots.PreviewInfo;
+ bots.getPreviewMedias#a2a5594d bot:InputUser = Vector<BotPreviewMedia>;
+ bots.reorderPreviewMedias#b627f3aa bot:InputUser lang_code:string order:Vector<InputMedia> = Bool;
+ messages.requestMainWebView#c9e01e7b flags:# compact:flags.7?true peer:InputPeer bot:InputUser start_param:flags.1?string theme_params:flags.0?DataJSON platform:string = WebViewResult;
+ payments.getStarsGiftOptions#d3c96bc8 flags:# user_id:flags.0?InputUser = Vector<StarsGiftOption>;
```

[`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.getPopularAppBots`](../../method/bots.getPopularAppBots/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md) , [`bots.getPreviewMedias`](../../method/bots.getPreviewMedias/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`messages.requestMainWebView`](../../method/messages.requestMainWebView/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md)

### Changed 1

```diff
- contacts.getTopPeers#973478b6 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:long = contacts.TopPeers;
+ contacts.getTopPeers#973478b6 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true bots_app:flags.16?true offset:int limit:int hash:long = contacts.TopPeers;
```

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md)

## Constructors `+9 ~5 -1`

### Added 9

```diff
+ botPreviewMedia#23e91ba3 date:int media:MessageMedia = BotPreviewMedia;
+ bots.popularAppBots#1991b13b flags:# next_offset:flags.0?string users:Vector<User> = bots.PopularAppBots;
+ bots.previewInfo#ca71d64 media:Vector<BotPreviewMedia> lang_codes:Vector<string> = bots.PreviewInfo;
+ inputStorePaymentStarsGift#1d741ef7 user_id:InputUser stars:long currency:string amount:long = InputStorePaymentPurpose;
+ inputStorePaymentStarsTopup#dddd0f56 stars:long currency:string amount:long = InputStorePaymentPurpose;
+ mediaAreaWeather#49a6549c coordinates:MediaAreaCoordinates emoji:string temperature_c:double color:int = MediaArea;
+ messageActionGiftStars#45d5b021 flags:# currency:string amount:long stars:long crypto_currency:flags.0?string crypto_amount:flags.0?long transaction_id:flags.1?string = MessageAction;
+ starsGiftOption#5e0589f1 flags:# extended:flags.1?true stars:long store_product:flags.0?string currency:string amount:long = StarsGiftOption;
+ topPeerCategoryBotsApp#fd9e7bec = TopPeerCategory;
```

[`botPreviewMedia`](../../constructor/botPreviewMedia/README.md) , [`bots.popularAppBots`](../../constructor/bots.popularAppBots/README.md) , [`bots.previewInfo`](../../constructor/bots.previewInfo/README.md) , [`inputStorePaymentStarsGift`](../../constructor/inputStorePaymentStarsGift/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`mediaAreaWeather`](../../constructor/mediaAreaWeather/README.md) , [`messageActionGiftStars`](../../constructor/messageActionGiftStars/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`topPeerCategoryBotsApp`](../../constructor/topPeerCategoryBotsApp/README.md)

### Changed 5

```diff
- botInfo#8f300b57 flags:# user_id:flags.0?long description:flags.1?string description_photo:flags.4?Photo description_document:flags.5?Document commands:flags.2?Vector<BotCommand> menu_button:flags.3?BotMenuButton = BotInfo;
+ botInfo#8f300b57 flags:# has_preview_medias:flags.6?true user_id:flags.0?long description:flags.1?string description_photo:flags.4?Photo description_document:flags.5?Document commands:flags.2?Vector<BotCommand> menu_button:flags.3?BotMenuButton = BotInfo;
- documentAttributeVideo#d38ff1c2 flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int = DocumentAttribute;
+ documentAttributeVideo#17399fad flags:# round_message:flags.0?true supports_streaming:flags.1?true nosound:flags.3?true duration:double w:int h:int preload_prefix_size:flags.2?int video_start_ts:flags.4?double = DocumentAttribute;
- inputInvoiceStars#1da33ad8 option:StarsTopupOption = InputInvoice;
+ inputInvoiceStars#65f00ce3 purpose:InputStorePaymentPurpose = InputInvoice;
- starsTransaction#2db5418f flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> = StarsTransaction;
+ starsTransaction#2db5418f flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> = StarsTransaction;
- user#215c4438 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?int color:flags2.8?PeerColor profile_color:flags2.9?PeerColor = User;
+ user#83314fca flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?int color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int = User;
```

[`botInfo`](../../constructor/botInfo/README.md) , [`documentAttributeVideo`](../../constructor/documentAttributeVideo/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`user`](../../constructor/user/README.md)

### Removed 1

```diff
- inputStorePaymentStars#4f0ee8df flags:# stars:long currency:string amount:long = InputStorePaymentPurpose;
```

## Types `+4`

### Added 4

[`BotPreviewMedia`](../../type/BotPreviewMedia/README.md) , [`bots.PopularAppBots`](../../type/bots.PopularAppBots/README.md) , [`bots.PreviewInfo`](../../type/bots.PreviewInfo/README.md) , [`StarsGiftOption`](../../type/StarsGiftOption/README.md)
