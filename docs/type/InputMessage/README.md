[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputMessage

# InputMessage

A message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputMessage/](https://tl.liveproto.dev/type/InputMessage/)
* Telegram docs : [core.telegram.org/type/InputMessage](https://core.telegram.org/type/InputMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputMessageID`](../../constructor/inputMessageID/README.md) | `#a676a322` | Message by ID |
| [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) | `#bad88395` | Message to which the specified message replies to |
| [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) | `#86872538` | Pinned message |
| [`inputMessageCallbackQuery`](../../constructor/inputMessageCallbackQuery/README.md) | `#acfa1a7e` | Used by bots for fetching information about the message that originated a callback query |

## Signature

```tl
inputMessageID#a676a322 id:int = InputMessage;
inputMessageReplyTo#bad88395 id:int = InputMessage;
inputMessagePinned#86872538 = InputMessage;
inputMessageCallbackQuery#acfa1a7e id:int query_id:long = InputMessage;
```

## Used by

### Accepted by 2

[`channels.getMessages`](../../method/channels.getMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
