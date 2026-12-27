[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / getRequirementsToContact

# users.getRequirementsToContact

Check whether we can write to the specified users, used to implement bulk checks for Premium-only messages and paid messages

```tl
users.getRequirementsToContact#d89a83a3 id:Vector<InputUser> = Vector<RequirementToContact>;
```

* ID : `#d89a83a3`
* Schema : API , Layer 233
* Added : [Layer 200](../../layer/200/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.getRequirementsToContact/](https://tl.liveproto.dev/method/users.getRequirementsToContact/)
* Telegram docs : [core.telegram.org/method/users.getRequirementsToContact](https://core.telegram.org/method/users.getRequirementsToContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | Users to check |

## Result

`Vector<`[`RequirementToContact`](../../type/RequirementToContact/README.md)`>`

Constructors that can be returned : [`requirementToContactEmpty`](../../constructor/requirementToContactEmpty/README.md) , [`requirementToContactPremium`](../../constructor/requirementToContactPremium/README.md) , [`requirementToContactPaidMessages`](../../constructor/requirementToContactPaidMessages/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Added
