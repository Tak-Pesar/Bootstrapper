[Overview](../../README.md) / [Constructors](../../constructors.md) / [chatlists](../../constructors.md#chatlists) / chatlistInviteAlready

# chatlists.chatlistInviteAlready

Updated info about a chat folder deep link we already imported

```tl
chatlists.chatlistInviteAlready#fa87f659 filter_id:int missing_peers:Vector<Peer> already_peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
```

* ID : `#fa87f659`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatlists.chatlistInviteAlready/](https://tl.liveproto.dev/constructor/chatlists.chatlistInviteAlready/)
* Telegram docs : [core.telegram.org/constructor/chatlists.chatlistInviteAlready](https://core.telegram.org/constructor/chatlists.chatlistInviteAlready)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `filter_id` | `int` | Required | ID of the imported folder |
| `missing_peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | New peers to be imported |
| `already_peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | Peers that were already imported |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Related chat information |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related user information |

## Type

[`chatlists.ChatlistInvite`](../../type/chatlists.ChatlistInvite/README.md)

Other constructors of this type : [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md)

## Related

[`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) , [`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`chatlists.chatlistUpdates`](../../constructor/chatlists.chatlistUpdates/README.md) , [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
