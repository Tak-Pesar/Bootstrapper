[Overview](../../README.md) / [Layers](../../layers.md) / Layer 154

# Layer 154

Compared with layer 152

* Date : 2023-03-07
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/34c1bd950e93fa580d5e4f211145041a86702d21/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 152](../../layer/152/README.md)
* Next : [Layer 155](../../layer/155/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/154/](https://tl.liveproto.dev/layer/154/)

## Methods `+7 ~6`

### Added 7

```diff
+ bots.getBotInfo#75ec12e6 lang_code:string = Vector<string>;
+ bots.setBotInfo#a365df7a flags:# lang_code:string about:flags.0?string description:flags.1?string = Bool;
+ messages.getBotApp#34fdc5c3 app:InputBotApp hash:long = messages.BotApp;
+ messages.requestAppWebView#8c5a3b3c flags:# write_allowed:flags.0?true peer:InputPeer app:InputBotApp start_param:flags.1?string theme_params:flags.2?DataJSON platform:string = AppWebViewResult;
+ stickers.changeSticker#f5537ebc flags:# sticker:InputDocument emoji:flags.0?string mask_coords:flags.1?MaskCoords keywords:flags.2?string = messages.StickerSet;
+ stickers.deleteStickerSet#87704394 stickerset:InputStickerSet = Bool;
+ stickers.renameStickerSet#124b1c00 stickerset:InputStickerSet title:string = messages.StickerSet;
```

[`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.requestAppWebView`](../../method/messages.requestAppWebView/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md)

### Changed 6

```diff
- help.getAppConfig#98914110 = JSONValue;
+ help.getAppConfig#61e3f854 hash:int = help.AppConfig;
- messages.getMessageReadParticipants#2c6f97b7 peer:InputPeer msg_id:int = Vector<long>;
+ messages.getMessageReadParticipants#31c1c44f peer:InputPeer msg_id:int = Vector<ReadParticipantDate>;
- messages.requestSimpleWebView#299bec8e flags:# bot:InputUser url:string theme_params:flags.0?DataJSON platform:string = SimpleWebViewResult;
+ messages.requestSimpleWebView#299bec8e flags:# from_switch_webview:flags.1?true bot:InputUser url:string theme_params:flags.0?DataJSON platform:string = SimpleWebViewResult;
- messages.setInlineBotResults#eb5ea206 flags:# gallery:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotInlineResult> cache_time:int next_offset:flags.2?string switch_pm:flags.3?InlineBotSwitchPM = Bool;
+ messages.setInlineBotResults#bb12a419 flags:# gallery:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotInlineResult> cache_time:int next_offset:flags.2?string switch_pm:flags.3?InlineBotSwitchPM switch_webview:flags.4?InlineBotWebView = Bool;
- stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true animated:flags.1?true videos:flags.4?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
+ stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true animated:flags.1?true videos:flags.4?true emojis:flags.5?true text_color:flags.6?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
- stickers.setStickerSetThumb#9a364e30 stickerset:InputStickerSet thumb:InputDocument = messages.StickerSet;
+ stickers.setStickerSetThumb#a76a5392 flags:# stickerset:InputStickerSet thumb:flags.0?InputDocument thumb_document_id:flags.1?long = messages.StickerSet;
```

[`help.getAppConfig`](../../method/help.getAppConfig/README.md) , [`messages.getMessageReadParticipants`](../../method/messages.getMessageReadParticipants/README.md) , [`messages.requestSimpleWebView`](../../method/messages.requestSimpleWebView/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

## Constructors `+10 ~5 -1`

### Added 10

```diff
+ appWebViewResultUrl#3c1b4f0d url:string = AppWebViewResult;
+ botApp#95fcd1d6 flags:# id:long access_hash:long short_name:string title:string description:string photo:Photo document:flags.0?Document hash:long = BotApp;
+ botAppNotModified#5da674b7 = BotApp;
+ help.appConfig#dd18782e hash:int config:JSONValue = help.AppConfig;
+ help.appConfigNotModified#7cde641d = help.AppConfig;
+ inlineBotWebView#b57295d5 text:string url:string = InlineBotWebView;
+ inputBotAppID#a920bd7a id:long access_hash:long = InputBotApp;
+ inputBotAppShortName#908c0407 bot_id:InputUser short_name:string = InputBotApp;
+ messages.botApp#eb50adf5 flags:# inactive:flags.0?true request_write_access:flags.1?true app:BotApp = messages.BotApp;
+ readParticipantDate#4a4ff172 user_id:long date:int = ReadParticipantDate;
```

[`botApp`](../../constructor/botApp/README.md) , [`botAppNotModified`](../../constructor/botAppNotModified/README.md) , [`help.appConfig`](../../constructor/help.appConfig/README.md) , [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md) , [`inlineBotWebView`](../../constructor/inlineBotWebView/README.md) , [`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`messages.botApp`](../../constructor/messages.botApp/README.md) , [`readParticipantDate`](../../constructor/readParticipantDate/README.md)

### Changed 5

```diff
- config#232566ac flags:# phonecalls_enabled:flags.1?true default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true ignore_phone_entities:flags.5?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true pfs_enabled:flags.13?true force_try_ipv6:flags.14?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int stickers_faved_limit:int channels_read_media_period:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int pinned_infolder_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int reactions_default:flags.15?Reaction = Config;
+ config#cc1a241e flags:# default_p2p_contacts:flags.3?true preload_featured_stickers:flags.4?true revoke_pm_inbox:flags.6?true blocked_mode:flags.8?true force_try_ipv6:flags.14?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> dc_txt_domain_name:string chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int push_chat_period_ms:int push_chat_limit:int edit_time_limit:int revoke_time_limit:int revoke_pm_time_limit:int rating_e_decay:int stickers_recent_limit:int channels_read_media_period:int tmp_sessions:flags.0?int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string autoupdate_url_prefix:flags.7?string gif_search_username:flags.9?string venue_search_username:flags.10?string img_search_username:flags.11?string static_maps_provider:flags.12?string caption_length_max:int message_length_max:int webfile_dc_id:int suggested_lang_code:flags.2?string lang_pack_version:flags.2?int base_lang_pack_version:flags.2?int reactions_default:flags.15?Reaction autologin_token:flags.16?string = Config;
- inputStickerSetItem#ffa0a496 flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords = InputStickerSetItem;
+ inputStickerSetItem#32da9e9c flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords keywords:flags.1?string = InputStickerSetItem;
- messageActionBotAllowed#abe9affe domain:string = MessageAction;
+ messageActionBotAllowed#c516d679 flags:# attach_menu:flags.1?true domain:flags.0?string app:flags.2?BotApp = MessageAction;
- messages.botResults#947ca848 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM results:Vector<BotInlineResult> cache_time:int users:Vector<User> = messages.BotResults;
+ messages.botResults#e021f2f6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM switch_webview:flags.3?InlineBotWebView results:Vector<BotInlineResult> cache_time:int users:Vector<User> = messages.BotResults;
- sponsoredMessage#3a836df8 flags:# recommended:flags.5?true show_peer_photo:flags.6?true random_id:bytes from_id:flags.3?Peer chat_invite:flags.4?ChatInvite chat_invite_hash:flags.4?string channel_post:flags.2?int start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> = SponsoredMessage;
+ sponsoredMessage#fc25b828 flags:# recommended:flags.5?true show_peer_photo:flags.6?true random_id:bytes from_id:flags.3?Peer chat_invite:flags.4?ChatInvite chat_invite_hash:flags.4?string channel_post:flags.2?int start_param:flags.0?string message:string entities:flags.1?Vector<MessageEntity> sponsor_info:flags.7?string additional_info:flags.8?string = SponsoredMessage;
```

[`config`](../../constructor/config/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`messageActionBotAllowed`](../../constructor/messageActionBotAllowed/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md)

### Removed 1

```diff
- messageActionAttachMenuBotAllowed#e7e75f97 = MessageAction;
```

## Types `+7`

### Added 7

`AppWebViewResult`

[`BotApp`](../../type/BotApp/README.md) , [`help.AppConfig`](../../type/help.AppConfig/README.md) , [`InlineBotWebView`](../../type/InlineBotWebView/README.md) , [`InputBotApp`](../../type/InputBotApp/README.md) , [`messages.BotApp`](../../type/messages.BotApp/README.md) , [`ReadParticipantDate`](../../type/ReadParticipantDate/README.md)
