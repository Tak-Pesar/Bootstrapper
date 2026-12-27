[Overview](../../README.md) / [Layers](../../layers.md) / Layer 121

# Layer 121

Compared with layer 120

* Date : 2020-12-01
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/62eaa3f22519f477e392a00f69eee90a861236c3/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 120](../../layer/120/README.md)
* Next : [Layer 122](../../layer/122/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/121/](https://tl.liveproto.dev/layer/121/)

## Constructors `+2 ~1`

### Added 2

```diff
+ inputMessageCallbackQuery#acfa1a7e id:int query_id:long = InputMessage;
+ photoPathSize#d8214d41 type:string bytes:bytes = PhotoSize;
```

[`inputMessageCallbackQuery`](../../constructor/inputMessageCallbackQuery/README.md) , [`photoPathSize`](../../constructor/photoPathSize/README.md)

### Changed 1

```diff
- channel#d31a961e flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
+ channel#d31a961e flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true slowmode_enabled:flags.22?true call_active:flags.23?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?Vector<RestrictionReason> admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
```

[`channel`](../../constructor/channel/README.md)
