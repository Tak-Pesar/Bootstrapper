[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPeerNotifySettings

# InputPeerNotifySettings

Notifications settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPeerNotifySettings/](https://tl.liveproto.dev/type/InputPeerNotifySettings/)
* Telegram docs : [core.telegram.org/type/InputPeerNotifySettings](https://core.telegram.org/type/InputPeerNotifySettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) | `#cacb6ae2` | Notification settings |

## Signature

```tl
inputPeerNotifySettings#cacb6ae2 flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?NotificationSound stories_muted:flags.6?Bool stories_hide_sender:flags.7?Bool stories_sound:flags.8?NotificationSound = InputPeerNotifySettings;
```

## Used by

### Accepted by 1

[`account.updateNotifySettings`](../../method/account.updateNotifySettings/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
