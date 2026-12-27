[Overview](../../README.md) / [Layers](../../layers.md) / Layer 67

# Layer 67

Compared with layer 66

* Date : 2017-06-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/8ae159dd66599ee8bea55af854bd126e05a72af4/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 66](../../layer/66/README.md)
* Next : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/67/](https://tl.liveproto.dev/layer/67/)

## Methods `+6 ~1`

### Added 6

```diff
+ langpack.getDifference#b2e4d7d from_version:int = LangPackDifference;
+ langpack.getLangPack#9ab5c58e lang_code:string = LangPackDifference;
+ langpack.getLanguages#800fd57d = Vector<LangPackLanguage>;
+ langpack.getStrings#2e1ee318 lang_code:string keys:Vector<string> = Vector<LangPackString>;
+ messages.uploadMedia#519bc2b1 peer:InputPeer media:InputMedia = MessageMedia;
+ stickers.createStickerSet#4da2730c flags:# masks:flags.0?true user_id:InputUser title:string short_name:string stickers:Vector<InputStickerSetItem> = Bool;
```

[`langpack.getDifference`](../../method/langpack.getDifference/README.md) , [`langpack.getLangPack`](../../method/langpack.getLangPack/README.md) , [`langpack.getLanguages`](../../method/langpack.getLanguages/README.md) , [`langpack.getStrings`](../../method/langpack.getStrings/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md)

### Changed 1

```diff
- initConnection#69796de9 {X:Type} api_id:int device_model:string system_version:string app_version:string lang_code:string query:!X = X;
+ initConnection#c7481da6 {X:Type} api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string query:!X = X;
```

[`initConnection`](../../method/initConnection/README.md)

## Constructors `+9 ~1`

### Added 9

```diff
+ help.configSimple#d997c3c5 date:int expires:int dc_id:int ip_port_list:Vector<ipPort> = help.ConfigSimple;
+ inputStickerSetItem#ffa0a496 flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords = InputStickerSetItem;
+ langPackDifference#f385c1f6 lang_code:string from_version:int version:int strings:Vector<LangPackString> = LangPackDifference;
+ langPackLanguage#117698f1 name:string native_name:string lang_code:string = LangPackLanguage;
+ langPackString#cad181f6 key:string value:string = LangPackString;
+ langPackStringDeleted#2979eeb2 key:string = LangPackString;
+ langPackStringPluralized#6c47ac9f flags:# key:string zero_value:flags.0?string one_value:flags.1?string two_value:flags.2?string few_value:flags.3?string many_value:flags.4?string other_value:string = LangPackString;
+ updateLangPack#56022f4d difference:LangPackDifference = Update;
+ updateLangPackTooLong#10c2404b = Update;
```

[`help.configSimple`](../../constructor/help.configSimple/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`langPackDifference`](../../constructor/langPackDifference/README.md) , [`langPackLanguage`](../../constructor/langPackLanguage/README.md) , [`langPackString`](../../constructor/langPackString/README.md) , [`langPackStringDeleted`](../../constructor/langPackStringDeleted/README.md) , [`langPackStringPluralized`](../../constructor/langPackStringPluralized/README.md) , [`updateLangPack`](../../constructor/updateLangPack/README.md) , [`updateLangPackTooLong`](../../constructor/updateLangPackTooLong/README.md)

### Changed 1

```diff
- config#cb601684 flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string disabled_features:Vector<DisabledFeature> = Config;
+ config#7feec888 flags:# phonecalls_enabled:flags.1?true date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int tmp_sessions:flags.0?int pinned_dialogs_count_max:int call_receive_timeout_ms:int call_ring_timeout_ms:int call_connect_timeout_ms:int call_packet_timeout_ms:int me_url_prefix:string suggested_lang_code:flags.2?string lang_pack_version:flags.2?int disabled_features:Vector<DisabledFeature> = Config;
```

[`config`](../../constructor/config/README.md)

## Types `+5`

### Added 5

[`help.ConfigSimple`](../../type/help.ConfigSimple/README.md) , [`InputStickerSetItem`](../../type/InputStickerSetItem/README.md) , [`LangPackDifference`](../../type/LangPackDifference/README.md) , [`LangPackLanguage`](../../type/LangPackLanguage/README.md) , [`LangPackString`](../../type/LangPackString/README.md)
