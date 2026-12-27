[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / ResolvedBusinessChatLinks

# account.ResolvedBusinessChatLinks

Contains info about a single resolved business chat deep link

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.ResolvedBusinessChatLinks/](https://tl.liveproto.dev/type/account.ResolvedBusinessChatLinks/)
* Telegram docs : [core.telegram.org/type/account.ResolvedBusinessChatLinks](https://core.telegram.org/type/account.ResolvedBusinessChatLinks)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.resolvedBusinessChatLinks`](../../constructor/account.resolvedBusinessChatLinks/README.md) | `#9a23af21` | Contains info about a single resolved business chat deep link |

## Signature

```tl
account.resolvedBusinessChatLinks#9a23af21 flags:# peer:Peer message:string entities:flags.0?Vector<MessageEntity> chats:Vector<Chat> users:Vector<User> = account.ResolvedBusinessChatLinks;
```

## Used by

### Returned by 1

[`account.resolveBusinessChatLink`](../../method/account.resolveBusinessChatLink/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
