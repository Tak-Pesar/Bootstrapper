[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / updateSavedReactionTag

# messages.updateSavedReactionTag

Update the description of a saved message tag

```tl
messages.updateSavedReactionTag#60297dec flags:# reaction:Reaction title:flags.0?string = Bool;
```

* ID : `#60297dec`
* Schema : API , Layer 233
* Added : [Layer 171](../../layer/171/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.updateSavedReactionTag/](https://tl.liveproto.dev/method/messages.updateSavedReactionTag/)
* Telegram docs : [core.telegram.org/method/messages.updateSavedReactionTag](https://core.telegram.org/method/messages.updateSavedReactionTag)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | Reaction associated to the tag |
| `title` | `string` | Optional `flags.0` | Tag description, max 12 UTF-8 characters; to remove the description call the method without setting this flag |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |

## Related

[`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
