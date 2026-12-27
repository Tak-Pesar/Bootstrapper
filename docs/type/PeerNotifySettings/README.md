[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PeerNotifySettings

# PeerNotifySettings

Notification settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PeerNotifySettings/](https://tl.liveproto.dev/type/PeerNotifySettings/)
* Telegram docs : [core.telegram.org/type/PeerNotifySettings](https://core.telegram.org/type/PeerNotifySettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) | `#99622c0c` | Notification settings |

## Signature

```tl
peerNotifySettings#99622c0c flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int ios_sound:flags.3?NotificationSound android_sound:flags.4?NotificationSound other_sound:flags.5?NotificationSound stories_muted:flags.6?Bool stories_hide_sender:flags.7?Bool stories_ios_sound:flags.8?NotificationSound stories_android_sound:flags.9?NotificationSound stories_other_sound:flags.10?NotificationSound = PeerNotifySettings;
```

## Used by

### Returned by 1

[`account.getNotifySettings`](../../method/account.getNotifySettings/README.md)

### Contained in 7

[`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`dialog`](../../constructor/dialog/README.md) , [`dialogCommunity`](../../constructor/dialogCommunity/README.md) , [`forumTopic`](../../constructor/forumTopic/README.md) , [`updateNotifySettings`](../../constructor/updateNotifySettings/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
