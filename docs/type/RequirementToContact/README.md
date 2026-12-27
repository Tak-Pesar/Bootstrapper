[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RequirementToContact

# RequirementToContact

Specifies a requirement that must be satisfied in order to contact a user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RequirementToContact/](https://tl.liveproto.dev/type/RequirementToContact/)
* Telegram docs : [core.telegram.org/type/RequirementToContact](https://core.telegram.org/type/RequirementToContact)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`requirementToContactEmpty`](../../constructor/requirementToContactEmpty/README.md) | `#050a9839` | This user can be freely contacted |
| [`requirementToContactPremium`](../../constructor/requirementToContactPremium/README.md) | `#e581e4e9` | This user requires us to buy a Premium subscription in order to contact them |
| [`requirementToContactPaidMessages`](../../constructor/requirementToContactPaidMessages/README.md) | `#b4f67e93` | This user requires us to pay the specified amount of Telegram Stars to send them a message, see here for the full flow |

## Signature

```tl
requirementToContactEmpty#50a9839 = RequirementToContact;
requirementToContactPremium#e581e4e9 = RequirementToContact;
requirementToContactPaidMessages#b4f67e93 stars_amount:long = RequirementToContact;
```

## Used by

### Returned by 1

[`users.getRequirementsToContact`](../../method/users.getRequirementsToContact/README.md)

## Layer history

* [Layer 200](../../layer/200/README.md) : Added
