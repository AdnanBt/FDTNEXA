
/**
 * FDTNexa Offline Field Tool
 * Stage 1: Calculator
 * Stage 2: Excel workbook generation
 */

import templateUrl from './offline-assets/N10-9610.xlsx?url';
import JSZip from 'jszip';

const EXCEL_MIME =
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

/**
 * Load the original Excel template.
 * Vite includes this asset in the production build.
 */
export async function loadFieldToolTemplate() {
    const response = await fetch(templateUrl);

    if (!response.ok) {
        throw new Error('Unable to load the Field Tool Excel template.');
    }

    return await response.arrayBuffer();
}

/**
 * Escape text before inserting it into XML.
 */
function escapeXml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&apos;');
}

/**
 * Replace a cell's XML content while preserving its style.
 */

function findCell(xml, reference) {
    const escapedReference = reference.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

    const pattern = new RegExp(
        `(<c\\b(?=[^>]*\\br="${escapedReference}")[^>]*?)(?:\\s*/>|>([\\s\\S]*?)<\\/c>)`
    );

    const match = xml.match(pattern);

    if (!match) {
        throw new Error(`Excel template cell ${reference} was not found.`);
    }

    return {
        pattern,
        openingTag: match[1],
        content: match[2] || '',
        closingTag: '</c>',
    };
}

/**
 * Insert a numeric value into an existing cell.
 */

function setNumericCell(xml, reference, value) {
    const cell = findCell(xml, reference);

    const content = `<v>${Number(value)}</v>`;

    return xml.replace(
        cell.pattern,
        `${cell.openingTag}>${content}${cell.closingTag}`
    );
}

function setFormulaResult(xml, reference, value) {
    const cell = findCell(xml, reference);

    if (!/<f(?:\s[^>]*)?>[\s\S]*?<\/f>/.test(cell.content)) {
        throw new Error(`Formula missing from Excel cell ${reference}.`);
    }

    let content;

    if (/<v(?:\s[^>]*)?>[\s\S]*?<\/v>/.test(cell.content)) {
        content = cell.content.replace(
            /<v(?:\s[^>]*)?>[\s\S]*?<\/v>/,
            `<v>${Number(value)}</v>`
        );
    } else {
        content = cell.content.replace(
            /<\/f>/,
            `</f><v>${Number(value)}</v>`
        );
    }

    return xml.replace(
        cell.pattern,
        `${cell.openingTag}>${content}${cell.closingTag}`
    );
}

/**
 * Clear an existing Excel cell while preserving its formatting.
 */
function clearCell(xml, reference) {
    const cell = findCell(xml, reference);

    return xml.replace(
        cell.pattern,
        `${cell.openingTag}/>`
    );
}

/**
 * Insert a formula and its calculated result into an existing cell.
 * Preserves the cell's original formatting.
 */
function setFormulaCell(xml, reference, formula, value) {
    const cell = findCell(xml, reference);

    const content =
        `<f>${escapeXml(formula)}</f><v>${Number(value)}</v>`;

    return xml.replace(
        cell.pattern,
        `${cell.openingTag}>${content}</c>`
    );
}

function setTextCell(xml, reference, value) {
    const cell = findCell(xml, reference);

    const openingTag = cell.openingTag.replace(
        /\s+t="[^"]*"/,
        ''
    );

    const content =
        `<is><t xml:space="preserve">${escapeXml(value)}</t></is>`;

    return xml.replace(
        cell.pattern,
        `${openingTag} t="inlineStr">${content}${cell.closingTag}`
    );
}
/**
 * Convert YYYY-MM-DD to an Excel date serial.
 */
function toExcelDate(dateValue) {
    const date = dateValue
        ? new Date(`${dateValue}T00:00:00Z`)
        : new Date();

    if (Number.isNaN(date.getTime())) {
        throw new Error('Invalid test date.');
    }

    const excelEpoch = Date.UTC(1899, 11, 30);

    return Math.floor(
        (Date.UTC(
            date.getUTCFullYear(),
            date.getUTCMonth(),
            date.getUTCDate()
        ) - excelEpoch) / 86400000
    );
}

/**
 * Update workbook calculation settings.
 * Original formulas remain in place.
 */
function enableExcelRecalculation(xml) {
    if (/<calcPr\b[^>]*\/>/.test(xml)) {
        return xml.replace(/<calcPr\b([^>]*)\/>/, (match, attributes) => {
            let updated = attributes
                .replace(/\s+fullCalcOnLoad="[^"]*"/, '')
                .replace(/\s+forceFullCalc="[^"]*"/, '')
                .replace(/\s+calcMode="[^"]*"/, '');

            return `<calcPr${updated} fullCalcOnLoad="1" forceFullCalc="1" calcMode="auto"/>`;
        });
    }

    return xml.replace(
        '</workbook>',
        '<calcPr fullCalcOnLoad="1" forceFullCalc="1" calcMode="auto"/></workbook>'
    );
}


/**
 * Add the uploaded company logo to the Excel workbook.
 * Matches the existing online generator:
 * A1, 760 x 100 px, offset 5 x 2 px.
 */
async function addCompanyLogo(workbook, sheetXml, logoFile) {
    if (!logoFile || !logoFile.size) {
        return sheetXml;
    }

    // Support PNG and JPEG images.
    const mimeTypes = {
        'image/png': {
            extension: 'png',
            contentType: 'image/png',
        },
        'image/jpeg': {
            extension: 'jpg',
            contentType: 'image/jpeg',
        },
    };

    const image = mimeTypes[logoFile.type];

    if (!image) {
        throw new Error('Company logo must be a PNG or JPEG image.');
    }

    if (logoFile.size > 2 * 1024 * 1024) {
        throw new Error('Company logo must not exceed 2 MB.');
    }

    if (/<drawing\b/.test(sheetXml)) {
        throw new Error('The Excel template already contains a drawing.');
    }

    const emu = 9525;

    const width = 760;
    const height = 100;

    const cx = width * emu;
    const cy = height * emu;

    const offsetX = 5 * emu;
    const offsetY = 2 * emu;

    const imagePath = `xl/media/company-logo.${image.extension}`;

    // Add the uploaded image to the workbook.
    const imageBuffer = await logoFile.arrayBuffer();

    workbook.file(imagePath, imageBuffer);

    // Find the existing worksheet relationships.
    const sheetRelsPath = 'xl/worksheets/_rels/sheet1.xml.rels';

    let sheetRels = await workbook.file(sheetRelsPath).async('string');

    const relationshipIds = [
        ...sheetRels.matchAll(/\bId="rId(\d+)"/g)
    ].map(match => Number(match[1]));

    const nextId = Math.max(0, ...relationshipIds) + 1;
    const drawingRelId = `rId${nextId}`;

    sheetRels = sheetRels.replace(
        '</Relationships>',
        `<Relationship Id="${drawingRelId}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/></Relationships>`
    );

    workbook.file(sheetRelsPath, sheetRels);

    // Create the drawing relationship to the image.
    const drawingRelsPath =
        'xl/drawings/_rels/drawing1.xml.rels';

    const drawingRels =
        `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>` +
        `<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">` +
        `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/company-logo.${image.extension}"/>` +
        `</Relationships>`;

    workbook.file(drawingRelsPath, drawingRels);

    // Create the Excel DrawingML image.
    const drawingXml = `
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<xdr:wsDr
    xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing"
    xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
    xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <xdr:oneCellAnchor>
        <xdr:from>
            <xdr:col>0</xdr:col>
            <xdr:colOff>${offsetX}</xdr:colOff>
            <xdr:row>0</xdr:row>
            <xdr:rowOff>${offsetY}</xdr:rowOff>
        </xdr:from>
        <xdr:ext cx="${cx}" cy="${cy}"/>
        <xdr:pic>
            <xdr:nvPicPr>
    <xdr:cNvPr id="1" name="Logo"/>
    <xdr:cNvPicPr>
        <a:picLocks noChangeAspect="0"/>
    </xdr:cNvPicPr>
</xdr:nvPicPr>
            <xdr:blipFill>
                <a:blip r:embed="rId1"/>
                <a:stretch>
                    <a:fillRect/>
                </a:stretch>
            </xdr:blipFill>
            <xdr:spPr>
                <a:xfrm>
                    <a:off x="0" y="0"/>
                    <a:ext cx="${cx}" cy="${cy}"/>
                </a:xfrm>
                <a:prstGeom prst="rect">
                    <a:avLst/>
                </a:prstGeom>
            </xdr:spPr>
        </xdr:pic>
        <xdr:clientData/>
    </xdr:oneCellAnchor>
</xdr:wsDr>`;
    workbook.file(
        'xl/drawings/drawing1.xml',
        drawingXml.trim()
    );

    // Update Excel content types.
    const contentTypesPath = '[Content_Types].xml';

    let contentTypes = await workbook.file(contentTypesPath).async('string');

    if (!new RegExp(
        `<Default\\b[^>]*Extension="${image.extension}"`,
        'i'
    ).test(contentTypes)) {
        contentTypes = contentTypes.replace(
            '</Types>',
            `<Default Extension="${image.extension}" ContentType="${image.contentType}"/></Types>`
        );
    }

    contentTypes = contentTypes.replace(
        '</Types>',
        '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/></Types>'
    );

    workbook.file(contentTypesPath, contentTypes);

    // Register the drawing in the worksheet.
    if (!/xmlns:r=/.test(sheetXml)) {
        sheetXml = sheetXml.replace(
            /<worksheet\b/,
            '<worksheet xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
        );
    }

    sheetXml = sheetXml.replace(
        '</worksheet>',
        `<drawing r:id="${drawingRelId}"/></worksheet>`
    );

    return sheetXml;
}

/**
 * Existing FDTNexa calculator.
 */
export function calculateFieldResults({
    A,
    B,
    D,
    F,
    H,
    J,
    P,
    M,
    N,
    O
}) {    A = Number(A);
    B = Number(B);
    D = Number(D);
    F = Number(F);
    H = Number(H);
    J = Number(J);
    P = Number(P);
    M = Number(M);
    N = Number(N);
    O = Number(O);

    if (
        !Number.isFinite(A) ||
        !Number.isFinite(B) ||
        !Number.isFinite(D) ||
        !Number.isFinite(F) ||
        !Number.isFinite(H) ||
        !Number.isFinite(J) ||
        !Number.isFinite(P) ||
        !Number.isFinite(M) ||
        !Number.isFinite(N) ||
        A <= B ||
        D < 0 ||
        F <= 0 ||
        H <= J ||
        J < 0 ||
        P < 0 ||
        M <= 0 ||
      !Number.isFinite(O) ||
       O <= 0 ||
       O > 100 ||
        N < (P - 2) ||
        N > (P + 2)    ) {
        return {
            valid: false,
            dryDensity: 0,
            compaction: 0
        };
    }

    // Existing Field Tool formulas.
    const C = A - B;
    const E = C - D;
    const G = E / F;
    const K = H - J;

    if (
        !Number.isFinite(G) ||
        G <= 0
    ) {
        return {
            valid: false,
            dryDensity: 0,
            compaction: 0
        };
    }

    const L = K / G;
    const Q = (L / (P + 100)) * 100;
    const compaction = (Q / M) * 100;

    if (
        !Number.isFinite(Q) ||
        !Number.isFinite(compaction)
    ) {
        return {
            valid: false,
            dryDensity: 0,
            compaction: 0
        };
    }

    return {
        valid: true,
        dryDensity: Q,
        compaction,
        optimumMoisture: N
    };
}

/**
 * Generate an Excel workbook from the original template.
 *
 * Supports all nine measurements and project/test information.
 * Test number 1–5 selects Excel columns G–K.
 * Returns a Blob. Does not automatically download or save it.
 */
export async function generateFieldToolExcel(data) {
    const results = calculateFieldResults(data);

    if (!results.valid) {
        throw new Error('Please enter valid Field Tool measurements.');
    }

    // Validate the selected test number.
    const testNo =
        data.test_no === '' || data.test_no == null
            ? 1
            : Number(data.test_no);

    if (!Number.isInteger(testNo) || testNo < 1 || testNo > 5) {
        throw new Error('Test number must be between 1 and 5.');
    }

    // Excel test columns: Test 1 = G, Test 2 = H, etc.
    const testColumn = String.fromCharCode(71 + testNo - 1);
    const allTestColumns = ['G', 'H', 'I', 'J', 'K'];

    // Read all nine user measurements.
    const A = Number(data.A);
    const B = Number(data.B);
    const D = Number(data.D);
    const F = Number(data.F);
    const H = Number(data.H);
    const J = Number(data.J);
    const P = Number(data.P);
const M = Number(data.M);
const N = Number(data.N);
const O = Number(data.O);

    // Engineering calculations.
    const C = A - B;
    const E = C - D;
    const G = E / F;
    const K = H - J;
    const L = K / G;
    const Q = results.dryDensity;
    const compaction = results.compaction;

    // Load the original Excel workbook.
    const templateBuffer = await loadFieldToolTemplate();
    const workbook = await JSZip.loadAsync(templateBuffer);

    const worksheetFile = workbook.file('xl/worksheets/sheet1.xml');
    const workbookFile = workbook.file('xl/workbook.xml');

    if (!worksheetFile || !workbookFile) {
        throw new Error('The original Excel workbook is incomplete.');
    }

    let sheetXml = await worksheetFile.async('string');
    let workbookXml = await workbookFile.async('string');
// Remove the outdated template calculation chain.
// Excel will rebuild it using the generated formulas.
const relationshipsFile = workbook.file(
    'xl/_rels/workbook.xml.rels'
);

const contentTypesFile = workbook.file(
    '[Content_Types].xml'
);

if (!relationshipsFile || !contentTypesFile) {
    throw new Error('Excel workbook metadata is incomplete.');
}

let relationshipsXml = await relationshipsFile.async('string');
let contentTypesXml = await contentTypesFile.async('string');

// Remove the calculation-chain relationship.
relationshipsXml = relationshipsXml.replace(
    /<Relationship\b(?=[^>]*\bType="[^"]*\/calcChain")[^>]*\/>/g,
    ''
);

// Remove the calculation-chain content-type declaration.
contentTypesXml = contentTypesXml.replace(
    /<Override\b(?=[^>]*\bPartName="\/xl\/calcChain\.xml")[^>]*\/>/g,
    ''
);

// Remove the obsolete calculation-chain file.
workbook.remove('xl/calcChain.xml');

// Save the cleaned content types before adding the optional logo.
// addCompanyLogo() will then extend this updated XML.
workbook.file('[Content_Types].xml', contentTypesXml);
    // Clear all five test columns first.
    // This removes the template's example measurements and results.
    const measurementRows = [18, 19, 21, 23, 26, 27, 31, 32, 35];
    const formulaRows = [20, 22, 24, 28, 29, 36, 37];

    for (const column of allTestColumns) {
        for (const row of measurementRows) {
            sheetXml = clearCell(sheetXml, `${column}${row}`);
        }

        for (const row of formulaRows) {
            sheetXml = clearCell(sheetXml, `${column}${row}`);
        }
    }

    // Insert the nine measurements into the selected test column.
    const measurements = {
        [`${testColumn}18`]: A,
        [`${testColumn}19`]: B,
        [`${testColumn}21`]: D,
        [`${testColumn}23`]: F,
        [`${testColumn}26`]: H,
        [`${testColumn}27`]: J,
        [`${testColumn}31`]: M,
        [`${testColumn}32`]: N,
        [`${testColumn}35`]: P,
    };

    for (const [cell, value] of Object.entries(measurements)) {
        sheetXml = setNumericCell(sheetXml, cell, value);
    }

    // Insert formulas and their calculated results.
    // The formulas use the selected test column.
    const formulaResults = {
        [`${testColumn}20`]: {
            formula: `${testColumn}18-${testColumn}19`,
            value: C,
        },
        [`${testColumn}22`]: {
            formula: `${testColumn}20-${testColumn}21`,
            value: E,
        },
        [`${testColumn}24`]: {
            formula: `${testColumn}22/${testColumn}23`,
            value: G,
        },
        [`${testColumn}28`]: {
            formula: `${testColumn}26-${testColumn}27`,
            value: K,
        },
        [`${testColumn}29`]: {
            formula: `${testColumn}28/${testColumn}24`,
            value: L,
        },
        [`${testColumn}36`]: {
            formula: `${testColumn}29/(${testColumn}35+100)*100`,
            value: Q,
        },
        [`${testColumn}37`]: {
            formula: `${testColumn}36/${testColumn}31*100`,
            value: compaction,
        },
    };

    for (const [cell, result] of Object.entries(formulaResults)) {
        sheetXml = setFormulaCell(
            sheetXml,
            cell,
            result.formula,
            result.value
        );
    }

    // Insert project information.
    if (data.project_title) {
        sheetXml = setTextCell(
            sheetXml,
            'C5',
            data.project_title
        );
    }

    if (data.contract_no) {
        sheetXml = setTextCell(
            sheetXml,
            'C6',
            data.contract_no
        );
    }

    if (data.rfi_no) {
        sheetXml = setTextCell(
            sheetXml,
            'D9',
            data.rfi_no
        );
    }

    // Insert test date.
    sheetXml = setNumericCell(
        sheetXml,
        'D10',
        toExcelDate(data.test_date)
    );

    if (data.layer_ref) {
        sheetXml = setTextCell(
            sheetXml,
            'D12',
            data.layer_ref
        );
    }

    if (data.location) {
        sheetXml = setTextCell(
            sheetXml,
            'D14',
            data.location
        );
    }
// Insert Zone Identifier and Zone Reference.
sheetXml = setTextCell(
    sheetXml,
    'F14',
    data.zone_identifier || ''
);

sheetXml = setTextCell(
    sheetXml,
    'H14',
    data.zone_reference || ''
);

// Insert specified compaction (O), shared across all tests.
sheetXml = setNumericCell(
    sheetXml,
    'G33',
    O
);

    // Row 16 already contains the test headings 1–5.
    // Do not overwrite those headings with the selected test number.

    // Ask Excel to recalculate when the workbook opens.
    workbookXml = enableExcelRecalculation(workbookXml);

    // Add the optional company logo.
    if (data.logo) {
        sheetXml = await addCompanyLogo(
            workbook,
            sheetXml,
            data.logo
        );
    }

    // Update ZIP contents.
workbook.file('xl/worksheets/sheet1.xml', sheetXml);
workbook.file('xl/workbook.xml', workbookXml);
workbook.file(
    'xl/_rels/workbook.xml.rels',
    relationshipsXml
);

    // Generate the Excel file.
    return await workbook.generateAsync({
        type: 'blob',
        mimeType: EXCEL_MIME,
        compression: 'DEFLATE',
        compressionOptions: {
            level: 6
        }
    });
}
