[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / notificationSoundLocal

# notificationSoundLocal

Indicates a specific local notification sound should be used

```tl
notificationSoundLocal#830b9ae4 title:string data:string = NotificationSound;
```

* ID : `#830b9ae4`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/notificationSoundLocal/](https://tl.liveproto.dev/constructor/notificationSoundLocal/)
* Telegram docs : [core.telegram.org/constructor/notificationSoundLocal](https://core.telegram.org/constructor/notificationSoundLocal)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Notification sound title |
| `data` | `string` | Required | Notification sound identifier (arbitrary data used by the client to identify a specific local notification sound) |

## Type

[`NotificationSound`](../../type/NotificationSound/README.md)

Other constructors of this type : [`notificationSoundDefault`](../../constructor/notificationSoundDefault/README.md) , [`notificationSoundNone`](../../constructor/notificationSoundNone/README.md) , [`notificationSoundRingtone`](../../constructor/notificationSoundRingtone/README.md)

## Related

[`notificationSoundDefault`](../../constructor/notificationSoundDefault/README.md) , [`notificationSoundNone`](../../constructor/notificationSoundNone/README.md) , [`notificationSoundRingtone`](../../constructor/notificationSoundRingtone/README.md) , [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md) , [`reactionNotificationsFromAll`](../../constructor/reactionNotificationsFromAll/README.md) , [`reactionNotificationsFromContacts`](../../constructor/reactionNotificationsFromContacts/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
