[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessRecipients

# BusinessRecipients

Specifies the chats that can receive Telegram Business away and greeting messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessRecipients/](https://tl.liveproto.dev/type/BusinessRecipients/)
* Telegram docs : [core.telegram.org/type/BusinessRecipients](https://core.telegram.org/type/BusinessRecipients)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessRecipients`](../../constructor/businessRecipients/README.md) | `#21108ff7` | Specifies the chats that can receive Telegram Business away and greeting messages |

## Signature

```tl
businessRecipients#21108ff7 flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<long> = BusinessRecipients;
```

## Used by

### Contained in 2

[`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
