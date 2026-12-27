[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerNotifySettings

# peerNotifySettings

Notification settings

```tl
peerNotifySettings#99622c0c flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int ios_sound:flags.3?NotificationSound android_sound:flags.4?NotificationSound other_sound:flags.5?NotificationSound stories_muted:flags.6?Bool stories_hide_sender:flags.7?Bool stories_ios_sound:flags.8?NotificationSound stories_android_sound:flags.9?NotificationSound stories_other_sound:flags.10?NotificationSound = PeerNotifySettings;
```

* ID : `#99622c0c`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerNotifySettings/](https://tl.liveproto.dev/constructor/peerNotifySettings/)
* Telegram docs : [core.telegram.org/constructor/peerNotifySettings](https://core.telegram.org/constructor/peerNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `show_previews` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | (Ternary value) If set, indicates whether or not to display previews of messages in notifications; otherwise the default behavior should be used |
| `silent` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | (Ternary value) If set, indicates whether to mute or unmute the peer; otherwise the default behavior should be used |
| `mute_until` | `int` | Optional `flags.2` | Mute all notifications until this date |
| `ios_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.3` | Notification sound for the official iOS application |
| `android_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.4` | Notification sound for the official android application |
| `other_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.5` | Notification sound for other applications |
| `stories_muted` | [`Bool`](../../type/Bool/README.md) | Optional `flags.6` | Whether story notifications should be disabled |
| `stories_hide_sender` | [`Bool`](../../type/Bool/README.md) | Optional `flags.7` | Whether the sender name should be displayed in story notifications |
| `stories_ios_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.8` | Sound for story notifications on the official iOS application |
| `stories_android_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.9` | Sound for story notifications on the official Android application |
| `stories_other_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.10` | Sound for story notifications on other applications |

## Type

[`PeerNotifySettings`](../../type/PeerNotifySettings/README.md)

## Related

[`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`inputNotifyPeer`](../../constructor/inputNotifyPeer/README.md) , [`reactionsNotifySettings`](../../constructor/reactionsNotifySettings/README.md) , [`updateNotifySettings`](../../constructor/updateNotifySettings/README.md) , [`updatePeerSettings`](../../constructor/updatePeerSettings/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 2](../../layer/2/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
