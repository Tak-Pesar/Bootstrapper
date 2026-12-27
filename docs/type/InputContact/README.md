[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputContact

# InputContact

Object defines a contact from the user's phone book

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputContact/](https://tl.liveproto.dev/type/InputContact/)
* Telegram docs : [core.telegram.org/type/InputContact](https://core.telegram.org/type/InputContact)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md) | `#6a1dc4be` | Phone contact |

## Signature

```tl
inputPhoneContact#6a1dc4be flags:# client_id:long phone:string first_name:string last_name:string note:flags.0?TextWithEntities = InputContact;
```

## Used by

### Accepted by 1

[`contacts.importContacts`](../../method/contacts.importContacts/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
