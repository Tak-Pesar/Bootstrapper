[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ContactStatus

# ContactStatus

Contact status: online / offline

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ContactStatus/](https://tl.liveproto.dev/type/ContactStatus/)
* Telegram docs : [core.telegram.org/type/ContactStatus](https://core.telegram.org/type/ContactStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contactStatus`](../../constructor/contactStatus/README.md) | `#16d9703b` | Contact status: online / offline |

## Signature

```tl
contactStatus#16d9703b user_id:long status:UserStatus = ContactStatus;
```

## Used by

### Returned by 1

[`contacts.getStatuses`](../../method/contacts.getStatuses/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
