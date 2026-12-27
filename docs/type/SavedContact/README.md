[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SavedContact

# SavedContact

Saved contact

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SavedContact/](https://tl.liveproto.dev/type/SavedContact/)
* Telegram docs : [core.telegram.org/type/SavedContact](https://core.telegram.org/type/SavedContact)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`savedPhoneContact`](../../constructor/savedPhoneContact/README.md) | `#1142bd56` | Saved contact |

## Signature

```tl
savedPhoneContact#1142bd56 phone:string first_name:string last_name:string date:int = SavedContact;
```

## Used by

### Returned by 1

[`contacts.getSaved`](../../method/contacts.getSaved/README.md)

## Layer history

* [Layer 81](../../layer/81/README.md) : Added
