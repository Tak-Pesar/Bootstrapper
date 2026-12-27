[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessChatLink

# businessChatLink

Contains info about a business chat deep link created by the current account

```tl
businessChatLink#b4ae666f flags:# link:string message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string views:int = BusinessChatLink;
```

* ID : `#b4ae666f`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessChatLink/](https://tl.liveproto.dev/constructor/businessChatLink/)
* Telegram docs : [core.telegram.org/constructor/businessChatLink](https://core.telegram.org/constructor/businessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `link` | `string` | Required | Business chat deep link |
| `message` | `string` | Required | Message to pre-fill in the message input field |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.0` | Message entities for styled text |
| `title` | `string` | Optional `flags.1` | Human-readable name of the link, to simplify management in the UI (only visible to the creator of the link) |
| `views` | `int` | Required | Number of times the link was resolved (clicked/scanned/etc...) |

## Type

[`BusinessChatLink`](../../type/BusinessChatLink/README.md)

## Related

[`inputBusinessChatLink`](../../constructor/inputBusinessChatLink/README.md) , [`messageActionChatJoinedByLink`](../../constructor/messageActionChatJoinedByLink/README.md) , [`chat`](../../constructor/chat/README.md) , [`businessIntro`](../../constructor/businessIntro/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
