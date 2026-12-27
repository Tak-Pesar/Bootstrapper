[Overview](../../README.md) / [Layers](../../layers.md) / Layer 44

# Layer 44

Compared with layer 43

* Date : 2015-12-28
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/b23cd9fc11ed93d344b85a02960b2ac658244f1e/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 43](../../layer/43/README.md)
* Next : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/44/](https://tl.liveproto.dev/layer/44/)

## Methods `+6`

### Added 6

```diff
+ messages.getContextBotResults#36e7d06c bot:InputUser query:string offset:string = messages.BotResults;
+ messages.getDocumentByHash#338e2464 sha256:bytes size:int mime_type:string = Document;
+ messages.getSavedGifs#83bf3d52 hash:int = messages.SavedGifs;
+ messages.saveGif#327a30cb id:InputDocument unsave:Bool = Bool;
+ messages.searchGifs#bf9a776b q:string offset:int = messages.FoundGifs;
+ messages.setContextBotResults#d7f2de0f flags:# media:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotContextResult> cache_time:int next_offset:flags.2?string = Bool;
```

[`messages.getDocumentByHash`](../../method/messages.getDocumentByHash/README.md) , [`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md) , [`messages.saveGif`](../../method/messages.saveGif/README.md)

## Constructors `+13 ~7`

### Added 13

```diff
+ botContextResult#ea0b7eec flags:# hide_url:flags.0?true webpage:WebPage = BotContextResult;
+ foundGif#d579cccb webpage:WebPage = FoundGif;
+ inputBotContextResult#a47850c5 flags:# hide_url:flags.20?true url:string type:flags.0?string title:flags.1?string description:flags.2?string thumb_url:flags.3?string content_url:flags.4?string content_type:flags.4?string w:flags.5?int h:flags.5?int duration:flags.6?int = InputBotContextResult;
+ inputMediaContextBotResult#48720fe8 flags:# media:flags.0?true bot:InputUser url:string query_id:long = InputMedia;
+ inputMediaGifExternal#4843b0fd url:string q:string = InputMedia;
+ inputMessagesFilterGif#ffc86587 = MessagesFilter;
+ messages.botResults#772740b1 flags:# media:flags.0?true query_id:long next_offset:flags.1?string results:Vector<BotContextResult> = messages.BotResults;
+ messages.foundGifs#450a1c0a next_offset:int results:Vector<FoundGif> = messages.FoundGifs;
+ messages.savedGifs#2e0709a5 hash:int gifs:Vector<Document> = messages.SavedGifs;
+ messages.savedGifsNotModified#e8025ca2 = messages.SavedGifs;
+ updateBotContextQuery#934bca16 query_id:long user_id:int query:string offset:string = Update;
+ updateSavedGifs#9375341e = Update;
+ webPageExternal#b08fbb93 flags:# url:string display_url:string type:flags.0?string title:flags.1?string description:flags.2?string thumb_url:flags.3?string content_url:flags.4?string content_type:flags.4?string w:flags.5?int h:flags.5?int duration:flags.6?int = WebPage;
```

[`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) , [`messages.savedGifsNotModified`](../../constructor/messages.savedGifsNotModified/README.md) , [`updateSavedGifs`](../../constructor/updateSavedGifs/README.md)

### Changed 7

```diff
- channel#678e9587 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true editor:flags.3?true moderator:flags.4?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true id:int access_hash:long title:string username:flags.6?string photo:ChatPhoto date:int version:int = Chat;
+ channel#4b1b7506 flags:# creator:flags.0?true kicked:flags.1?true left:flags.2?true editor:flags.3?true moderator:flags.4?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true id:int access_hash:long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string = Chat;
- config#6cb6e65e date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int disabled_features:Vector<DisabledFeature> = Config;
+ config#6bbc5f8 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int disabled_features:Vector<DisabledFeature> = Config;
- inputMediaDocument#d184e841 id:InputDocument = InputMedia;
+ inputMediaDocument#1a77f29c id:InputDocument caption:string = InputMedia;
- inputMediaUploadedDocument#ffe76b78 file:InputFile mime_type:string attributes:Vector<DocumentAttribute> = InputMedia;
+ inputMediaUploadedDocument#1d89306d file:InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string = InputMedia;
- inputMediaUploadedThumbDocument#41481486 file:InputFile thumb:InputFile mime_type:string attributes:Vector<DocumentAttribute> = InputMedia;
+ inputMediaUploadedThumbDocument#ad613491 file:InputFile thumb:InputFile mime_type:string attributes:Vector<DocumentAttribute> caption:string = InputMedia;
- messageMediaDocument#2fda2204 document:Document = MessageMedia;
+ messageMediaDocument#f3e02ea8 document:Document caption:string = MessageMedia;
- user#22e49072 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int = User;
+ user#cb574c74 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true id:int access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?string bot_context_placeholder:flags.19?string = User;
```

[`channel`](../../constructor/channel/README.md) , [`config`](../../constructor/config/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`user`](../../constructor/user/README.md)

## Types `+6`

### Added 6

`BotContextResult` , `FoundGif` , `InputBotContextResult` , `messages.FoundGifs`

[`messages.BotResults`](../../type/messages.BotResults/README.md) , [`messages.SavedGifs`](../../type/messages.SavedGifs/README.md)
