[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / NotificationSound

# NotificationSound

Represents a notification sound

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/NotificationSound/](https://tl.liveproto.dev/type/NotificationSound/)
* Telegram docs : [core.telegram.org/type/NotificationSound](https://core.telegram.org/type/NotificationSound)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`notificationSoundDefault`](../../constructor/notificationSoundDefault/README.md) | `#97e8bebe` | Indicates the default notification sound should be used |
| [`notificationSoundNone`](../../constructor/notificationSoundNone/README.md) | `#6f0c34df` | No notification sound should be used |
| [`notificationSoundLocal`](../../constructor/notificationSoundLocal/README.md) | `#830b9ae4` | Indicates a specific local notification sound should be used |
| [`notificationSoundRingtone`](../../constructor/notificationSoundRingtone/README.md) | `#ff6c8049` | A specific previously uploaded notification sound should be used |

## Signature

```tl
notificationSoundDefault#97e8bebe = NotificationSound;
notificationSoundNone#6f0c34df = NotificationSound;
notificationSoundLocal#830b9ae4 title:string data:string = NotificationSound;
notificationSoundRingtone#ff6c8049 id:long = NotificationSound;
```

## Used by

### Contained in 3

[`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`reactionsNotifySettings`](../../constructor/reactionsNotifySettings/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
