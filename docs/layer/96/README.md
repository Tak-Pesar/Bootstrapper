[Overview](../../README.md) / [Layers](../../layers.md) / Layer 96

# Layer 96

Compared with layer 95

* Date : 2019-03-24
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0cd7399dc91240ebbe36c9a2f570e34d26f17787/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 95](../../layer/95/README.md)
* Next : [Layer 97](../../layer/97/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/96/](https://tl.liveproto.dev/layer/96/)

## Methods `+2 ~2`

### Added 2

```diff
+ account.getAutoDownloadSettings#56da0b3f = account.AutoDownloadSettings;
+ account.saveAutoDownloadSettings#76f36233 flags:# low:flags.0?true high:flags.1?true settings:AutoDownloadSettings = Bool;
```

[`account.getAutoDownloadSettings`](../../method/account.getAutoDownloadSettings/README.md) , [`account.saveAutoDownloadSettings`](../../method/account.saveAutoDownloadSettings/README.md)

### Changed 2

```diff
- messages.getStatsURL#83f6c0cd peer:InputPeer = StatsURL;
+ messages.getStatsURL#812c2ae6 flags:# dark:flags.0?true peer:InputPeer params:string = StatsURL;
- phone.setCallRating#1c536a34 peer:InputPhoneCall rating:int comment:string = Updates;
+ phone.setCallRating#59ead627 flags:# user_initiative:flags.0?true peer:InputPhoneCall rating:int comment:string = Updates;
```

[`phone.setCallRating`](../../method/phone.setCallRating/README.md)

## Constructors `+2 ~1`

### Added 2

```diff
+ account.autoDownloadSettings#63cacf26 low:AutoDownloadSettings medium:AutoDownloadSettings high:AutoDownloadSettings = account.AutoDownloadSettings;
+ autoDownloadSettings#d246fd47 flags:# disabled:flags.0?true video_preload_large:flags.1?true audio_preload_next:flags.2?true phonecalls_less_data:flags.3?true photo_size_max:int video_size_max:int file_size_max:int = AutoDownloadSettings;
```

[`account.autoDownloadSettings`](../../constructor/account.autoDownloadSettings/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md)

### Changed 1

```diff
- updateChatPinnedMessage#22893b26 chat_id:int id:int = Update;
+ updateChatPinnedMessage#e10db349 chat_id:int id:int version:int = Update;
```

## Types `+2`

### Added 2

[`account.AutoDownloadSettings`](../../type/account.AutoDownloadSettings/README.md) , [`AutoDownloadSettings`](../../type/AutoDownloadSettings/README.md)
