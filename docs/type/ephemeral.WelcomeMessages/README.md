[Overview](../../README.md) / [Types](../../types.md) / [ephemeral](../../types.md#ephemeral) / WelcomeMessages

# ephemeral.WelcomeMessages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ephemeral.WelcomeMessages/](https://tl.liveproto.dev/type/ephemeral.WelcomeMessages/)
* Telegram docs : [core.telegram.org/type/ephemeral.WelcomeMessages](https://core.telegram.org/type/ephemeral.WelcomeMessages)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`ephemeral.welcomeMessagesNotModified`](../../constructor/ephemeral.welcomeMessagesNotModified/README.md) | `#59ffdb31` |  |
| [`ephemeral.welcomeMessages`](../../constructor/ephemeral.welcomeMessages/README.md) | `#104fc872` |  |

## Signature

```tl
ephemeral.welcomeMessagesNotModified#59ffdb31 = ephemeral.WelcomeMessages;
ephemeral.welcomeMessages#104fc872 hash:long messages:Vector<EphemeralMessage> = ephemeral.WelcomeMessages;
```

## Used by

### Returned by 1

[`ephemeral.getWelcomeMessages`](../../method/ephemeral.getWelcomeMessages/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Added
