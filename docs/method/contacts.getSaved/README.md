[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getSaved

# contacts.getSaved

Get all contacts, requires a takeout session, see here for more info

```tl
contacts.getSaved#82f1e39f = Vector<SavedContact>;
```

* ID : `#82f1e39f`
* Schema : API , Layer 233
* Added : [Layer 81](../../layer/81/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getSaved/](https://tl.liveproto.dev/method/contacts.getSaved/)
* Telegram docs : [core.telegram.org/method/contacts.getSaved](https://core.telegram.org/method/contacts.getSaved)

## Result

`Vector<`[`SavedContact`](../../type/SavedContact/README.md)`>`

Constructors that can be returned : [`savedPhoneContact`](../../constructor/savedPhoneContact/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TAKEOUT_INVALID` | The specified takeout ID is invalid |
| 403 | `TAKEOUT_REQUIRED` | A takeout session needs to be initialized first, see here for more info |

## Related

[`contacts.resetSaved`](../../method/contacts.resetSaved/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added
