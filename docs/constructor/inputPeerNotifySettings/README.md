[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerNotifySettings

# inputPeerNotifySettings

Notification settings

```tl
inputPeerNotifySettings#cacb6ae2 flags:# show_previews:flags.0?Bool silent:flags.1?Bool mute_until:flags.2?int sound:flags.3?NotificationSound stories_muted:flags.6?Bool stories_hide_sender:flags.7?Bool stories_sound:flags.8?NotificationSound = InputPeerNotifySettings;
```

* ID : `#cacb6ae2`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerNotifySettings/](https://tl.liveproto.dev/constructor/inputPeerNotifySettings/)
* Telegram docs : [core.telegram.org/constructor/inputPeerNotifySettings](https://core.telegram.org/constructor/inputPeerNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `show_previews` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | If the text of the message shall be displayed in notification |
| `silent` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | Peer was muted? |
| `mute_until` | `int` | Optional `flags.2` | Date until which all notifications shall be switched off |
| `sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.3` | Identifier of an audio file to play for notifications |
| `stories_muted` | [`Bool`](../../type/Bool/README.md) | Optional `flags.6` | Whether story notifications should be disabled |
| `stories_hide_sender` | [`Bool`](../../type/Bool/README.md) | Optional `flags.7` | Whether the sender name should be displayed in story notifications |
| `stories_sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Optional `flags.8` | Identifier of an audio file to play for story notifications |

## Type

[`InputPeerNotifySettings`](../../type/InputPeerNotifySettings/README.md)

## Related

[`inputNotifyPeer`](../../constructor/inputNotifyPeer/README.md) , [`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md) , [`inputFolderPeer`](../../constructor/inputFolderPeer/README.md) , [`inputNotifyBroadcasts`](../../constructor/inputNotifyBroadcasts/README.md) , [`inputNotifyChats`](../../constructor/inputNotifyChats/README.md)

## Layer history

* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 79](../../layer/79/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 2](../../layer/2/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
