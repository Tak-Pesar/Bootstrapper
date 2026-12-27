[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / resolvePhone

# contacts.resolvePhone

Resolve a phone number to get user info, if their privacy settings allow it

```tl
contacts.resolvePhone#8af94344 phone:string = contacts.ResolvedPeer;
```

* ID : `#8af94344`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.resolvePhone/](https://tl.liveproto.dev/method/contacts.resolvePhone/)
* Telegram docs : [core.telegram.org/method/contacts.resolvePhone](https://core.telegram.org/method/contacts.resolvePhone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone` | `string` | Required | Phone number in international format, possibly obtained from a phone number deep link |

## Result

[`contacts.ResolvedPeer`](../../type/contacts.ResolvedPeer/README.md)

Constructors that can be returned : [`contacts.resolvedPeer`](../../constructor/contacts.resolvedPeer/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_NOT_OCCUPIED` | No user is associated to the specified phone number |

## Related

[`contacts.deleteByPhones`](../../method/contacts.deleteByPhones/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
