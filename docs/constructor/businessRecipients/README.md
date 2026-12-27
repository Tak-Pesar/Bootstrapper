[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessRecipients

# businessRecipients

Specifies the chats that can receive Telegram Business away and greeting messages

```tl
businessRecipients#21108ff7 flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<long> = BusinessRecipients;
```

* ID : `#21108ff7`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessRecipients/](https://tl.liveproto.dev/constructor/businessRecipients/)
* Telegram docs : [core.telegram.org/constructor/businessRecipients](https://core.telegram.org/constructor/businessRecipients)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `existing_chats` | `true` | Flag `flags.0` | All existing private chats |
| `new_chats` | `true` | Flag `flags.1` | All new private chats |
| `contacts` | `true` | Flag `flags.2` | All private chats with contacts |
| `non_contacts` | `true` | Flag `flags.3` | All private chats with non-contacts |
| `exclude_selected` | `true` | Flag `flags.5` | If set, inverts the selection |
| `users` | `Vector<long>` | Optional `flags.4` | Only private chats with the specified users |

## Type

[`BusinessRecipients`](../../type/BusinessRecipients/README.md)

## Related

[`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) , [`businessIntro`](../../constructor/businessIntro/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
