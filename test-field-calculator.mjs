
import { calculateFieldResults } from './resources/js/field-tool-offline.js';

const result = calculateFieldResults({
    A: 9740,
    B: 3380,
    H: 6500,
    P: 8,
    M: 1.981,
    N: 8.6
});

console.log('FDTNexa Offline Calculator Test');
console.log('-------------------------------');
console.log('Valid:', result.valid);
console.log('Dry Density:', result.dryDensity);
console.log('Compaction:', result.compaction.toFixed(2) + '%');
console.log('Optimum Moisture:', result.optimumMoisture);
