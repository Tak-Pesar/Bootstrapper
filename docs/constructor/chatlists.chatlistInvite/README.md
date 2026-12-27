[Overview](../../README.md) / [Constructors](../../constructors.md) / [chatlists](../../constructors.md#chatlists) / chatlistInvite

# chatlists.chatlistInvite

Info about a chat folder deep link

```tl
chatlists.chatlistInvite#f10ece2f flags:# title_noanimate:flags.1?true title:TextWithEntities emoticon:flags.0?string peers:Vector<Peer> chats:Vector<Chat> users:Vector<User> = chatlists.ChatlistInvite;
```

* ID : `#f10ece2f`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatlists.chatlistInvite/](https://tl.liveproto.dev/constructor/chatlists.chatlistInvite/)
* Telegram docs : [core.telegram.org/constructor/chatlists.chatlistInvite](https://core.telegram.org/constructor/chatlists.chatlistInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `title_noanimate` | `true` | Flag `flags.1` | If set, any animated emojis present in title should not be animated and should be instead frozen on the first frame |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Name of the link |
| `emoticon` | `string` | Optional `flags.0` | Emoji to use as icon for the folder |
| `peers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Required | Supergroups and channels to join |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Related chat information |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Related user information |

## Type

[`chatlists.ChatlistInvite`](../../type/chatlists.ChatlistInvite/README.md)

Other constructors of this type : [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md)

## Related

[`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md) , [`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`chatlists.chatlistUpdates`](../../constructor/chatlists.chatlistUpdates/README.md) , [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 158](../../layer/158/README.md) : Added
