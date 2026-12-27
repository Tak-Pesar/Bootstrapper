[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessBotRecipients

# inputBusinessBotRecipients

Specifies the private chats that a connected business bot may interact with

```tl
inputBusinessBotRecipients#c4e5921e flags:# existing_chats:flags.0?true new_chats:flags.1?true contacts:flags.2?true non_contacts:flags.3?true exclude_selected:flags.5?true users:flags.4?Vector<InputUser> exclude_users:flags.6?Vector<InputUser> = InputBusinessBotRecipients;
```

* ID : `#c4e5921e`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessBotRecipients/](https://tl.liveproto.dev/constructor/inputBusinessBotRecipients/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessBotRecipients](https://core.telegram.org/constructor/inputBusinessBotRecipients)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `existing_chats` | `true` | Flag `flags.0` | Selects all existing private chats |
| `new_chats` | `true` | Flag `flags.1` | Selects all new private chats |
| `contacts` | `true` | Flag `flags.2` | Selects all private chats with contacts |
| `non_contacts` | `true` | Flag `flags.3` | Selects all private chats with non-contacts |
| `exclude_selected` | `true` | Flag `flags.5` | If set, then all private chats except the ones selected by existing\_chats, new\_chats, contacts, non\_contacts and users are chosen. Note that if this flag is set, any values passed in exclude\_users will be merged and moved into users by the server |
| `users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.4` | Explicitly selected private chats |
| `exclude_users` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Optional `flags.6` | Identifiers of private chats that are always excluded |

## Type

[`InputBusinessBotRecipients`](../../type/InputBusinessBotRecipients/README.md)

## Related

[`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputBotAppID`](../../constructor/inputBotAppID/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
