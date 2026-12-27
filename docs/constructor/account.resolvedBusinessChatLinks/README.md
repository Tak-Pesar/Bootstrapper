[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / resolvedBusinessChatLinks

# account.resolvedBusinessChatLinks

Contains info about a single resolved business chat deep link

```tl
account.resolvedBusinessChatLinks#9a23af21 flags:# peer:Peer message:string entities:flags.0?Vector<MessageEntity> chats:Vector<Chat> users:Vector<User> = account.ResolvedBusinessChatLinks;
```

* ID : `#9a23af21`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.resolvedBusinessChatLinks/](https://tl.liveproto.dev/constructor/account.resolvedBusinessChatLinks/)
* Telegram docs : [core.telegram.org/constructor/account.resolvedBusinessChatLinks](https://core.telegram.org/constructor/account.resolvedBusinessChatLinks)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | Destination peer |
| `message` | `string` | Required | Message to pre-fill in the message input field |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.0` | Message entities for styled text |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |

## Type

[`account.ResolvedBusinessChatLinks`](../../type/account.ResolvedBusinessChatLinks/README.md)

## Related

[`account.businessChatLinks`](../../constructor/account.businessChatLinks/README.md) , [`account.chatThemes`](../../constructor/account.chatThemes/README.md) , [`account.chatThemesNotModified`](../../constructor/account.chatThemesNotModified/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
