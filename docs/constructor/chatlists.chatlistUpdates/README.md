[Overview](../../README.md) / [Constructors](../../constructors.md) / [chatlists](../../constructors.md#chatlists) / chatlistUpdates

# chatlists.chatlistUpdates

Updated information about a chat folder deep link

```tl
chatlists.chatlistUpdates#93bd878d missing_peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistUpdates;
```

* ID : `#93bd878d`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatlists.chatlistUpdates/](https://tl.liveproto.dev/constructor/chatlists.chatlistUpdates/)
* Telegram docs : [core.telegram.org/constructor/chatlists.chatlistUpdates](https://core.telegram.org/constructor/chatlists.chatlistUpdates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `missing_peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | New peers to join |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Related chat information |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related user information |

## Type

[`chatlists.ChatlistUpdates`](../../type/chatlists.ChatlistUpdates/README.md)

## Related

[`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) , [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md) , [`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
