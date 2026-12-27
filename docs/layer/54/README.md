[Overview](../../README.md) / [Layers](../../layers.md) / Layer 54

# Layer 54

Compared with layer 53

* Date : 2016-07-28
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5df54371b5d847bf302bdb4eca70ab7be8bea5b3/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 53](../../layer/53/README.md)
* Next : [Layer 55](../../layer/55/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/54/](https://tl.liveproto.dev/layer/54/)

## Methods `+10 ~2 -1`

### Added 10

```diff
+ account.confirmPhone#5f2178c3 phone_code_hash:string phone_code:string = Bool;
+ account.sendConfirmPhoneCode#1516d7bd flags:# allow_flashcall:flags.0?true hash:string current_number:flags.0?Bool = auth.SentCode;
+ contest.saveDeveloperInfo#9a5f6e95 vk_id:int name:string phone_number:string age:int city:string = Bool;
+ messages.clearRecentStickers#ab02e5d2 = Bool;
+ messages.getArchivedStickers#906e241f offset_id:long limit:int = messages.ArchivedStickers;
+ messages.getFeaturedStickers#2dacca4f hash:int = messages.FeaturedStickers;
+ messages.getRecentStickers#99197c2c hash:int = messages.RecentStickers;
+ messages.getUnusedStickers#4309d65b limit:int = Vector<StickerSetCovered>;
+ messages.readFeaturedStickers#e21cbb = Bool;
+ messages.saveRecentSticker#348e39bf id:InputDocument unsave:Bool = Bool;
```

[`account.confirmPhone`](../../method/account.confirmPhone/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.readFeaturedStickers`](../../method/messages.readFeaturedStickers/README.md) , [`messages.saveRecentSticker`](../../method/messages.saveRecentSticker/README.md)

### Changed 2

```diff
- messages.installStickerSet#7b30c3a6 stickerset:InputStickerSet disabled:Bool = Bool;
+ messages.installStickerSet#c78fe460 stickerset:InputStickerSet archived:Bool = messages.StickerSetInstallResult;
- messages.setBotCallbackAnswer#481c591a flags:# alert:flags.1?true query_id:long message:flags.0?string = Bool;
+ messages.setBotCallbackAnswer#c927d44b flags:# alert:flags.1?true query_id:long message:flags.0?string url:flags.2?string = Bool;
```

[`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md)

### Removed 1

```diff
- register.saveDeveloperInfo#9a5f6e95 name:string email:string phone_number:string age:int city:string = Bool;
```

## Constructors `+10 ~7`

### Added 10

```diff
+ messages.archivedStickers#4fcba9c8 count:int sets:Vector<StickerSetCovered> = messages.ArchivedStickers;
+ messages.featuredStickers#f89d88e5 hash:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
+ messages.featuredStickersNotModified#4ede3cf = messages.FeaturedStickers;
+ messages.recentStickers#5ce20970 hash:int stickers:Vector<Document> = messages.RecentStickers;
+ messages.recentStickersNotModified#b17f890 = messages.RecentStickers;
+ messages.stickerSetInstallResultArchive#35e410a8 sets:Vector<StickerSetCovered> = messages.StickerSetInstallResult;
+ messages.stickerSetInstallResultSuccess#38641628 = messages.StickerSetInstallResult;
+ stickerSetCovered#6410a5d2 set:StickerSet cover:Document = StickerSetCovered;
+ updateReadFeaturedStickers#571d2742 = Update;
+ updateRecentStickers#9a422c20 = Update;
```

[`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) , [`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md) , [`messages.stickerSetInstallResultArchive`](../../constructor/messages.stickerSetInstallResultArchive/README.md) , [`messages.stickerSetInstallResultSuccess`](../../constructor/messages.stickerSetInstallResultSuccess/README.md) , [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`updateReadFeaturedStickers`](../../constructor/updateReadFeaturedStickers/README.md) , [`updateRecentStickers`](../../constructor/updateRecentStickers/README.md)

### Changed 7

```diff
- chatInvite#93e99b60 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true title:string = ChatInvite;
+ chatInvite#db74f558 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true title:string photo:ChatPhoto participants_count:int participants:flags.4?Vector<User> = ChatInvite;
- config#c9411388 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int disabled_features:Vector<DisabledFeature> = Config;
+ config#f401a4bf date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int stickers_recent_limit:int disabled_features:Vector<DisabledFeature> = Config;
- document#f9a39f4f id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int attributes:Vector<DocumentAttribute> = Document;
+ document#87232bc7 id:long access_hash:long date:int mime_type:string size:int thumb:PhotoSize dc_id:int version:int attributes:Vector<DocumentAttribute> = Document;
- future_salts#ae500895 req_msg_id:long now:int salts:vector<futureSalt> = FutureSalts;
+ future_salts#ae500895 req_msg_id:long now:int salts:vector<future_salt> = FutureSalts;
- inputDocumentFileLocation#4e45abe9 id:long access_hash:long = InputFileLocation;
+ inputDocumentFileLocation#430f0724 id:long access_hash:long version:int = InputFileLocation;
- messages.botCallbackAnswer#1264f1c6 flags:# alert:flags.1?true message:flags.0?string = messages.BotCallbackAnswer;
+ messages.botCallbackAnswer#b10df1fb flags:# alert:flags.1?true message:flags.0?string url:flags.2?string = messages.BotCallbackAnswer;
- stickerSet#cd303b41 flags:# installed:flags.0?true disabled:flags.1?true official:flags.2?true id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
+ stickerSet#cd303b41 flags:# installed:flags.0?true archived:flags.1?true official:flags.2?true id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
```

[`chatInvite`](../../constructor/chatInvite/README.md) , [`config`](../../constructor/config/README.md) , [`document`](../../constructor/document/README.md) , [`future_salts`](../../constructor/future_salts/README.md) , [`inputDocumentFileLocation`](../../constructor/inputDocumentFileLocation/README.md) , [`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

## Types `+5`

### Added 5

[`messages.ArchivedStickers`](../../type/messages.ArchivedStickers/README.md) , [`messages.FeaturedStickers`](../../type/messages.FeaturedStickers/README.md) , [`messages.RecentStickers`](../../type/messages.RecentStickers/README.md) , [`messages.StickerSetInstallResult`](../../type/messages.StickerSetInstallResult/README.md) , [`StickerSetCovered`](../../type/StickerSetCovered/README.md)
