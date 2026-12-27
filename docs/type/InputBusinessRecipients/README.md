[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBusinessRecipients

# InputBusinessRecipients

Specifies the chats that can receive Telegram Business away and greeting messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBusinessRecipients/](https://tl.liveproto.dev/type/InputBusinessRecipients/)
* Telegram docs : [core.telegram.org/type/InputBusinessRecipients](https://core.telegram.org/type/InputBusinessRecipients)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) | `#6f8b32aa` | Specifies the chats that can receive Telegram Business away and greeting messages |

## Signature

```tl
inputBusinessRecipients#6f8b32aa flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<InputUser> = InputBusinessRecipients;
```

## Used by

### Contained in 2

[`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
