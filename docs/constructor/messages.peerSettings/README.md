[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / peerSettings

# messages.peerSettings

Peer settings

```tl
messages.peerSettings#6880b94d settings:PeerSettings chats:Vector<Chat> users:Vector<User> = messages.PeerSettings;
```

* ID : `#6880b94d`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.peerSettings/](https://tl.liveproto.dev/constructor/messages.peerSettings/)
* Telegram docs : [core.telegram.org/constructor/messages.peerSettings](https://core.telegram.org/constructor/messages.peerSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `settings` | [`PeerSettings`](../../type/PeerSettings/README.md) | Required | Peer settings |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`messages.PeerSettings`](../../type/messages.PeerSettings/README.md)

## Related

[`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.checkedHistoryImportPeer`](../../constructor/messages.checkedHistoryImportPeer/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
