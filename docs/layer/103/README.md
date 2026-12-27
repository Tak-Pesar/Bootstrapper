[Overview](../../README.md) / [Layers](../../layers.md) / Layer 103

# Layer 103

Compared with layer 102

* Date : 2019-07-15
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3cda26778758f0b5dd8cb2739b6851df6992a55b/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 102](../../layer/102/README.md)
* Next : [Layer 104](../../layer/104/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/103/](https://tl.liveproto.dev/layer/103/)

## Methods `~1`

### Changed 1

```diff
- account.registerDevice#5cbea590 token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<int> = Bool;
+ account.registerDevice#68976c6f flags:# no_muted:flags.0?true token_type:int token:string app_sandbox:Bool secret:bytes other_uids:Vector<int> = Bool;
```

[`account.registerDevice`](../../method/account.registerDevice/README.md)

## Constructors `~1`

### Changed 1

```diff
- channel#4df30834 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
+ channel#4df30834 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true has_geo:flags.21?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
```

[`channel`](../../constructor/channel/README.md)
