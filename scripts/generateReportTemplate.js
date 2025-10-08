// generateReportTemplate.js
// Clean, valid template generator for the SAMS IEEE-style report

import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { Document, Paragraph, Packer, TextRun, AlignmentType, HeadingLevel } from 'docx';

const config = {
    meta: {
        projectTitle: 'Student Attendance Management System (SAMS) – IEEE-style Report Template',
        subtitle: 'Comprehensive Documentation and Technical Analysis',
        author: 'Report Generator',
        organization: 'Academic Institution',
        date: new Date().toISOString().slice(0, 10),
    },
    outputFileName: 'report_template.docx',
    include: {
        toc: false,
        abbreviations: true,
        abstract: true,
        introduction: true,
        literature: true,
        analysis: true,
        design: true,
        algorithms: true,
        materials: true,
        implementation: true,
        testing: true,
        results: true,
        conclusion: true,
        future: true,
        references: true,
        appendix: true,
    },
    content: {
        abbreviations: [
            'API – Application Programming Interface',
            'REST – Representational State Transfer',
            'MVC – Model-View-Controller',
            'ORM – Object-Relational Mapping',
            'RBAC – Role-Based Access Control',
            'CSV – Comma-Separated Values',
            'JSON – JavaScript Object Notation',
        ],
        abstract: [
            'This template provides a structured starting point for building an IEEE-style project report for the Student Attendance Management System (SAMS). It includes standard sections and placeholders you can replace with your own content.',
        ],
        introduction: [
            'Introduce the motivation, context, and problem statement for SAMS. Explain limitations of manual methods, the need for auditability, and the vision for centralized analytics.',
        ],
        literature: [
            'Summarize related work across manual, spreadsheet, biometric/RFID, QR/Barcode, and mobile-based systems. Highlight gaps that SAMS addresses in governance and analytics.',
        ],
        analysis: [
            'List functional and non-functional requirements. Describe user roles, RBAC, semester-aware analytics, and audit logging needs. Include constraints and assumptions.',
        ],
        design: [
            'Describe architecture (Laravel backend, Flutter app), core models (Student, Attendance, AttendanceLog, AcademicPeriod), and data flow. Provide diagrams as needed.',
        ],
        algorithms: [
            'Detail key algorithms and modules, such as attendance percentage calculations, performance categorization, and reporting filters by department/year.',
        ],
        materials: [
            'Document datasets, environment setup, tools, and libraries. Mention MySQL/MariaDB, Tailwind CSS, Laravel Sanctum, and the mobile app requirements.',
        ],
        implementation: [
            'Outline code structure, important controllers/routes, and integration points between web and mobile clients. Mention report generation utilities.',
        ],
        testing: [
            'Explain testing strategies for models, controllers, and API endpoints. Include sample test cases and data.',
        ],
        results: [
            'Discuss outcomes, analytics dashboards, and example reports. Include screenshots and usage metrics where available.',
        ],
        conclusion: [
            'Summarize achievements and impact. Reiterate benefits: efficiency, auditability, and reliable analytics.',
        ],
        future: [
            'List planned enhancements such as OAuth2/JWT, biometric integrations, QR automation, and advanced analytics.',
        ],
        references: [
            '[1] Project documentation and repository sources.',
            '[2] Laravel, Sanctum, and Eloquent ORM official docs.',
            '[3] Flutter framework documentation.',
        ],
        appendix: [
            'Include supplementary materials such as sample datasets, configuration snapshots, and extended tables.',
        ],
    },
};

function heading(text, level = 1) {
    return new Paragraph({
        text,
        heading: level === 1 ? HeadingLevel.HEADING_1 : level === 2 ? HeadingLevel.HEADING_2 : HeadingLevel.HEADING_3,
        alignment: AlignmentType.LEFT,
    });
}

function paragraph(text) {
    return new Paragraph({ children: [new TextRun(text)] });
}

function makeTitle(meta) {
    return [
        new Paragraph({
            alignment: AlignmentType.CENTER,
            children: [new TextRun({ text: meta.projectTitle, bold: true, size: 52 })],
        }),
        new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: meta.subtitle, italics: true })] }),
        new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: `Author: ${meta.author}` })] }),
        new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: `Organization: ${meta.organization}` })] }),
        new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: `Date: ${meta.date}` })] }),
        new Paragraph(''),
    ];
}

function addSection(docChildren, title, contentArray) {
    docChildren.push(heading(title, 1));
    contentArray.forEach((p) => docChildren.push(paragraph(p)));
}

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

async function generate() {
    const children = [];
    children.push(...makeTitle(config.meta));

    if (config.include.abbreviations) {
        addSection(children, 'List of Abbreviations', config.content.abbreviations);
    }
    if (config.include.abstract) {
        addSection(children, 'Abstract', config.content.abstract);
    }
    if (config.include.introduction) {
        addSection(children, 'Introduction', config.content.introduction);
    }
    if (config.include.literature) {
        addSection(children, 'Literature Review', config.content.literature);
    }
    if (config.include.analysis) {
        addSection(children, 'System Analysis', config.content.analysis);
    }
    if (config.include.design) {
        addSection(children, 'System Design', config.content.design);
    }
    if (config.include.algorithms) {
        addSection(children, 'Algorithms and Modules', config.content.algorithms);
    }
    if (config.include.materials) {
        addSection(children, 'Dataset and Materials', config.content.materials);
    }
    if (config.include.implementation) {
        addSection(children, 'Implementation', config.content.implementation);
    }
    if (config.include.testing) {
        addSection(children, 'Testing', config.content.testing);
    }
    if (config.include.results) {
        addSection(children, 'Results and Discussion', config.content.results);
    }
    if (config.include.conclusion) {
        addSection(children, 'Conclusion', config.content.conclusion);
    }
    if (config.include.future) {
        addSection(children, 'Future Enhancements', config.content.future);
    }
    if (config.include.references) {
        addSection(children, 'References', config.content.references);
    }
    if (config.include.appendix) {
        addSection(children, 'Appendix', config.content.appendix);
    }

    const doc = new Document({ sections: [{ children }] });
    const buffer = await Packer.toBuffer(doc);
    const outPath = path.join(__dirname, '..', 'public', config.outputFileName);
    fs.writeFileSync(outPath, buffer);
    console.log(`Report template generated: ${outPath}`);
}

generate().catch((err) => {
    console.error('Failed to generate report template:', err);
    process.exitCode = 1;
});