[Overview](../../README.md) / [Constructors](../../constructors.md) / [chatlists](../../constructors.md#chatlists) / exportedInvites

# chatlists.exportedInvites

Info about multiple chat folder deep links

```tl
chatlists.exportedInvites#10ab6dc7 invites:Vector<ExportedChatlistInvite> chats:Vector<Chat> users:Vector<User> = chatlists.ExportedInvites;
```

* ID : `#10ab6dc7`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatlists.exportedInvites/](https://tl.liveproto.dev/constructor/chatlists.exportedInvites/)
* Telegram docs : [core.telegram.org/constructor/chatlists.exportedInvites](https://core.telegram.org/constructor/chatlists.exportedInvites)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `invites` | `Vector<`[`ExportedChatlistInvite`](../../type/ExportedChatlistInvite/README.md)`>` | Required | The chat folder deep links |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Related chat information |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related user information |

## Type

[`chatlists.ExportedInvites`](../../type/chatlists.ExportedInvites/README.md)

## Related

[`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) , [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
