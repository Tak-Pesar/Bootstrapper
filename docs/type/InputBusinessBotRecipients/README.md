[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBusinessBotRecipients

# InputBusinessBotRecipients

Specifies the private chats that a connected business bot may interact with

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBusinessBotRecipients/](https://tl.liveproto.dev/type/InputBusinessBotRecipients/)
* Telegram docs : [core.telegram.org/type/InputBusinessBotRecipients](https://core.telegram.org/type/InputBusinessBotRecipients)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) | `#c4e5921e` | Specifies the private chats that a connected business bot may interact with |

## Signature

```tl
inputBusinessBotRecipients#c4e5921e flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<InputUser> exclude_users:flags.6?Vector<InputUser> = InputBusinessBotRecipients;
```

## Used by

### Accepted by 1

[`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
