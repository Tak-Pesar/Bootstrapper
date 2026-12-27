[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessChatLink

# inputBusinessChatLink

Contains info about a business chat deep link to be created by the current account

```tl
inputBusinessChatLink#11679fa7 flags:# message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string = InputBusinessChatLink;
```

* ID : `#11679fa7`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessChatLink/](https://tl.liveproto.dev/constructor/inputBusinessChatLink/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessChatLink](https://core.telegram.org/constructor/inputBusinessChatLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `message` | `string` | Required | Message to pre-fill in the message input field |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.0` | Message entities for styled text |
| `title` | `string` | Optional `flags.1` | Human-readable name of the link, to simplify management in the UI (only visible to the creator of the link) |

## Type

[`InputBusinessChatLink`](../../type/InputBusinessChatLink/README.md)

## Related

[`businessChatLink`](../../constructor/businessChatLink/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputChatPhoto`](../../constructor/inputChatPhoto/README.md) , [`inputChatTheme`](../../constructor/inputChatTheme/README.md) , [`inputEncryptedChat`](../../constructor/inputEncryptedChat/README.md) , [`inputNotifyChats`](../../constructor/inputNotifyChats/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
