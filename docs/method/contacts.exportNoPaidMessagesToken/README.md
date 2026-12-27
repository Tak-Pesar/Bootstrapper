[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / exportNoPaidMessagesToken

# contacts.exportNoPaidMessagesToken

```tl
contacts.exportNoPaidMessagesToken#83c586ae flags:# revoke:flags.0?true temporary:flags.1?true = ExportedNoPaidMessagesToken;
```

* ID : `#83c586ae`
* Schema : API , Layer 233
* Added : [Layer 232](../../layer/232/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.exportNoPaidMessagesToken/](https://tl.liveproto.dev/method/contacts.exportNoPaidMessagesToken/)
* Telegram docs : [core.telegram.org/method/contacts.exportNoPaidMessagesToken](https://core.telegram.org/method/contacts.exportNoPaidMessagesToken)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `revoke` | `true` | Flag `flags.0` |  |
| `temporary` | `true` | Flag `flags.1` |  |

## Result

[`ExportedNoPaidMessagesToken`](../../type/ExportedNoPaidMessagesToken/README.md)

Constructors that can be returned : [`exportedNoPaidMessagesToken`](../../constructor/exportedNoPaidMessagesToken/README.md)

## Related

[`contacts.importNoPaidMessagesToken`](../../method/contacts.importNoPaidMessagesToken/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Added
