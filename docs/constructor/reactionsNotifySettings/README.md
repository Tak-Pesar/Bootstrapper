[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / reactionsNotifySettings

# reactionsNotifySettings

Reaction notification settings, see here for more info

```tl
reactionsNotifySettings#71e4ea58 flags:# messages_notify_from:flags.0?ReactionNotificationsFrom stories_notify_from:flags.1?ReactionNotificationsFrom poll_votes_notify_from:flags.2?ReactionNotificationsFrom sound:NotificationSound show_previews:Bool = ReactionsNotifySettings;
```

* ID : `#71e4ea58`
* Schema : API , Layer 233
* Added : [Layer 178](../../layer/178/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/reactionsNotifySettings/](https://tl.liveproto.dev/constructor/reactionsNotifySettings/)
* Telegram docs : [core.telegram.org/constructor/reactionsNotifySettings](https://core.telegram.org/constructor/reactionsNotifySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `messages_notify_from` | [`ReactionNotificationsFrom`](../../type/ReactionNotificationsFrom/README.md) | Optional `flags.0` | Message reaction notification settings, if not set completely disables notifications/updates about message reactions |
| `stories_notify_from` | [`ReactionNotificationsFrom`](../../type/ReactionNotificationsFrom/README.md) | Optional `flags.1` | Story reaction notification settings, if not set completely disables notifications/updates about reactions to stories |
| `poll_votes_notify_from` | [`ReactionNotificationsFrom`](../../type/ReactionNotificationsFrom/README.md) | Optional `flags.2` | Non-anonymous poll vote notification settings, if not set completely disables notifications/updates about votes cast in the user's non-anonymous polls |
| `sound` | [`NotificationSound`](../../type/NotificationSound/README.md) | Required | Notification sound for reactions |
| `show_previews` | [`Bool`](../../type/Bool/README.md) | Required | If false, push notifications about message/story reactions will only be of type REACT\_HIDDEN/REACT\_STORY\_HIDDEN, without any information about the reacted-to story or the reaction itself |

## Type

[`ReactionsNotifySettings`](../../type/ReactionsNotifySettings/README.md)

## Related

[`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`updateNotifySettings`](../../constructor/updateNotifySettings/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`notifyBroadcasts`](../../constructor/notifyBroadcasts/README.md) , [`notifyChats`](../../constructor/notifyChats/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Added
