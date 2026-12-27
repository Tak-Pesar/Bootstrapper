[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BusinessBotRecipients

# BusinessBotRecipients

Specifies the private chats that a connected business bot may receive messages and interact with

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BusinessBotRecipients/](https://tl.liveproto.dev/type/BusinessBotRecipients/)
* Telegram docs : [core.telegram.org/type/BusinessBotRecipients](https://core.telegram.org/type/BusinessBotRecipients)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) | `#b88cf373` | Specifies the private chats that a connected business bot may receive messages and interact with |

## Signature

```tl
businessBotRecipients#b88cf373 flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<long> exclude_users:flags.6?Vector<long> = BusinessBotRecipients;
```

## Used by

### Contained in 1

[`connectedBot`](../../constructor/connectedBot/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
